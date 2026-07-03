<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Validation\Rule;

class MahasiswaController extends Controller
{
    private const STATUSES = [
        'Aktif',
        'Cuti',
        'Lulus',
        'DO',
    ];

    private const STOPWORDS = [
        'ada',
        'adalah',
        'akan',
        'aku',
        'atau',
        'bagi',
        'bahwa',
        'dan',
        'dari',
        'dengan',
        'di',
        'dia',
        'ini',
        'itu',
        'jadi',
        'kami',
        'karena',
        'ke',
        'lebih',
        'maka',
        'mereka',
        'pada',
        'saat',
        'saya',
        'sebagai',
        'sehingga',
        'serta',
        'untuk',
        'yang',
        'a',
        'an',
        'and',
        'in',
        'is',
        'of',
        'the',
        'to',
    ];

    public function index(Request $request)
    {
        $search = trim((string) $request->query('search', ''));
        $status = trim((string) $request->query('status', ''));
        $prodi = trim((string) $request->query('prodi', ''));

        $baseQuery = Mahasiswa::query()
            ->when($status !== '', fn ($query) => $query->where('status', $status))
            ->when($prodi !== '', fn ($query) => $query->where('prodi', $prodi));

        $mahasiswas = $search === ''
            ? (clone $baseQuery)->latest()->paginate(10)->withQueryString()
            : $this->smartSearch((clone $baseQuery)->latest()->get(), $search, $request);

        $summary = [
            'total' => Mahasiswa::count(),
            'aktif' => Mahasiswa::where('status', 'Aktif')->count(),
            'lulus' => Mahasiswa::where('status', 'Lulus')->count(),
            'avg_ipk' => Mahasiswa::whereNotNull('ipk')->avg('ipk'),
            'prodi_count' => Mahasiswa::query()->distinct('prodi')->count('prodi'),
        ];

        $statusCounts = Mahasiswa::query()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->orderBy('status')
            ->pluck('total', 'status');

        $prodiOptions = Mahasiswa::query()
            ->select('prodi')
            ->distinct()
            ->orderBy('prodi')
            ->pluck('prodi');

        $latestMahasiswas = Mahasiswa::latest()->take(5)->get();

        return view('mahasiswa', [
            'mahasiswas' => $mahasiswas,
            'summary' => $summary,
            'statusCounts' => $statusCounts,
            'statusOptions' => self::STATUSES,
            'prodiOptions' => $prodiOptions,
            'latestMahasiswas' => $latestMahasiswas,
            'charts' => $this->dashboardCharts($statusCounts),
            'filters' => [
                'search' => $search,
                'status' => $status,
                'prodi' => $prodi,
            ],
        ]);
    }

    public function create()
    {
        return view('mahasiswa.form', [
            'mahasiswa' => new Mahasiswa(['status' => 'Aktif']),
            'statusOptions' => self::STATUSES,
        ]);
    }

    public function store(Request $request)
    {
        Mahasiswa::create($this->validatedData($request));

        return redirect()
            ->route('dashboard')
            ->with('success', 'Data mahasiswa berhasil ditambahkan.');
    }

    public function show(Mahasiswa $mahasiswa)
    {
        return view('mahasiswa.show', [
            'mahasiswa' => $mahasiswa,
        ]);
    }

    public function edit(Mahasiswa $mahasiswa)
    {
        return view('mahasiswa.form', [
            'mahasiswa' => $mahasiswa,
            'statusOptions' => self::STATUSES,
        ]);
    }

    public function update(Request $request, Mahasiswa $mahasiswa)
    {
        $mahasiswa->update($this->validatedData($request, $mahasiswa));

        return redirect()
            ->route('dashboard')
            ->with('success', 'Data mahasiswa berhasil diperbarui.');
    }

    public function destroy(Mahasiswa $mahasiswa)
    {
        $mahasiswa->delete();

        return redirect()
            ->route('dashboard')
            ->with('success', 'Data mahasiswa berhasil dihapus.');
    }

    private function validatedData(Request $request, ?Mahasiswa $mahasiswa = null): array
    {
        $currentYear = now()->year + 1;

        return $request->validate([
            'nim' => [
                'required',
                'string',
                'max:30',
                Rule::unique('mahasiswas', 'nim')->ignore($mahasiswa?->id),
            ],
            'nama' => ['required', 'string', 'max:120'],
            'jenis_kelamin' => ['required', Rule::in(['L', 'P'])],
            'prodi' => ['required', 'string', 'max:120'],
            'angkatan' => ['required', 'integer', 'digits:4', 'min:2000', "max:{$currentYear}"],
            'semester' => ['required', 'integer', 'min:1', 'max:14'],
            'ipk' => ['nullable', 'numeric', 'min:0', 'max:4'],
            'status' => ['required', Rule::in(self::STATUSES)],
            'bio' => ['nullable', 'string'],
            'motivasi' => ['nullable', 'string'],
        ], [
            'nim.required' => 'NIM wajib diisi.',
            'nim.unique' => 'NIM sudah digunakan.',
            'nama.required' => 'Nama wajib diisi.',
            'jenis_kelamin.required' => 'Jenis kelamin wajib dipilih.',
            'prodi.required' => 'Program studi wajib diisi.',
            'angkatan.required' => 'Angkatan wajib diisi.',
            'angkatan.digits' => 'Angkatan harus 4 digit tahun.',
            'semester.required' => 'Semester wajib diisi.',
            'ipk.max' => 'IPK maksimal 4.00.',
            'status.required' => 'Status wajib dipilih.',
        ]);
    }

    private function smartSearch(Collection $candidates, string $keyword, Request $request): LengthAwarePaginator
    {
        $queryTokens = $this->tokenize($keyword);
        $keywordLower = $this->lowercase($keyword);
        $textScores = $this->tfIdfScores($candidates, $queryTokens);

        $ranked = $candidates
            ->map(function (Mahasiswa $mahasiswa) use ($keywordLower, $queryTokens, $textScores) {
                $structuredScore = $this->structuredScore($mahasiswa, $keywordLower, $queryTokens);
                $tfIdfScore = $textScores[$mahasiswa->id] ?? 0.0;

                $mahasiswa->smart_score = round($structuredScore + $tfIdfScore, 4);
                $mahasiswa->smart_source = $tfIdfScore > 0 && $structuredScore > 0
                    ? 'Data & teks'
                    : ($tfIdfScore > 0 ? 'Bio/Motivasi' : 'Data');

                return $mahasiswa;
            })
            ->filter(fn (Mahasiswa $mahasiswa) => $mahasiswa->smart_score > 0)
            ->sortByDesc('smart_score')
            ->values();

        $page = LengthAwarePaginator::resolveCurrentPage();
        $perPage = 10;

        return new LengthAwarePaginator(
            $ranked->slice(($page - 1) * $perPage, $perPage)->values(),
            $ranked->count(),
            $perPage,
            $page,
            [
                'path' => $request->url(),
                'query' => $request->query(),
            ],
        );
    }

    private function structuredScore(Mahasiswa $mahasiswa, string $keyword, array $queryTokens): float
    {
        $fields = [
            (string) $mahasiswa->nim,
            (string) $mahasiswa->nama,
            (string) $mahasiswa->prodi,
            (string) $mahasiswa->angkatan,
            (string) $mahasiswa->status,
        ];

        $score = 0.0;

        foreach ($fields as $field) {
            $fieldLower = $this->lowercase($field);

            if ($keyword !== '' && str_contains($fieldLower, $keyword)) {
                $score += 3.0;
            }

            foreach ($queryTokens as $token) {
                if (str_contains($fieldLower, $token)) {
                    $score += 1.0;
                }
            }
        }

        return min($score, 8.0);
    }

    private function tfIdfScores(Collection $mahasiswas, array $queryTokens): array
    {
        $queryTokens = array_values(array_unique($queryTokens));

        if ($mahasiswas->isEmpty() || $queryTokens === []) {
            return [];
        }

        $documents = $mahasiswas->mapWithKeys(function (Mahasiswa $mahasiswa) {
            return [
                $mahasiswa->id => $this->tokenize(trim((string) $mahasiswa->bio.' '.(string) $mahasiswa->motivasi)),
            ];
        });

        $documentFrequency = array_fill_keys($queryTokens, 0);

        foreach ($documents as $tokens) {
            $uniqueTokens = array_flip($tokens);

            foreach ($queryTokens as $token) {
                if (isset($uniqueTokens[$token])) {
                    $documentFrequency[$token]++;
                }
            }
        }

        $totalDocuments = max($documents->count(), 1);
        $scores = [];

        foreach ($documents as $id => $tokens) {
            if ($tokens === []) {
                $scores[$id] = 0.0;
                continue;
            }

            $tokenCounts = array_count_values($tokens);
            $totalTokens = count($tokens);
            $score = 0.0;

            foreach ($queryTokens as $token) {
                $termFrequency = ($tokenCounts[$token] ?? 0) / $totalTokens;
                $inverseDocumentFrequency = log(($totalDocuments + 1) / (($documentFrequency[$token] ?? 0) + 1)) + 1;
                $score += $termFrequency * $inverseDocumentFrequency;
            }

            $scores[$id] = $score * 100;
        }

        return $scores;
    }

    private function tokenize(string $text): array
    {
        $text = preg_replace('/[^\p{L}\p{N}\s]+/u', ' ', $this->lowercase($text)) ?? '';
        $tokens = preg_split('/\s+/', trim($text)) ?: [];

        return array_values(array_filter($tokens, function (string $token) {
            return strlen($token) > 2 && ! in_array($token, self::STOPWORDS, true);
        }));
    }

    private function lowercase(string $value): string
    {
        return function_exists('mb_strtolower')
            ? mb_strtolower($value, 'UTF-8')
            : strtolower($value);
    }

    private function dashboardCharts(Collection $statusCounts): array
    {
        $prodiRows = Mahasiswa::query()
            ->select('prodi')
            ->selectRaw('COUNT(*) as total')
            ->groupBy('prodi')
            ->orderBy('prodi')
            ->get();

        $angkatanRows = Mahasiswa::query()
            ->select('angkatan')
            ->selectRaw('COUNT(*) as total')
            ->groupBy('angkatan')
            ->orderBy('angkatan')
            ->get();

        $genderRows = Mahasiswa::query()
            ->select('jenis_kelamin')
            ->selectRaw('COUNT(*) as total')
            ->groupBy('jenis_kelamin')
            ->orderBy('jenis_kelamin')
            ->get();

        $avgIpkRows = Mahasiswa::query()
            ->whereNotNull('ipk')
            ->select('prodi')
            ->selectRaw('AVG(ipk) as rata_rata')
            ->groupBy('prodi')
            ->orderBy('prodi')
            ->get();

        return [
            'prodi' => $this->chartRows($prodiRows, 'prodi', 'total'),
            'angkatan' => $this->chartRows($angkatanRows, 'angkatan', 'total'),
            'gender' => [
                'labels' => $genderRows->pluck('jenis_kelamin')->map(fn ($gender) => $gender === 'L' ? 'Laki-laki' : 'Perempuan')->values(),
                'data' => $genderRows->pluck('total')->map(fn ($total) => (int) $total)->values(),
            ],
            'status' => [
                'labels' => collect(self::STATUSES)->values(),
                'data' => collect(self::STATUSES)->map(fn ($status) => (int) ($statusCounts[$status] ?? 0))->values(),
            ],
            'avg_ipk_prodi' => $this->chartRows($avgIpkRows, 'prodi', 'rata_rata', true),
        ];
    }

    private function chartRows(Collection $rows, string $labelKey, string $dataKey, bool $decimal = false): array
    {
        return [
            'labels' => $rows->pluck($labelKey)->map(fn ($label) => (string) $label)->values(),
            'data' => $rows->pluck($dataKey)->map(fn ($value) => $decimal ? round((float) $value, 2) : (int) $value)->values(),
        ];
    }
}
