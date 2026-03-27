<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>API Inspector</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-950 text-white">
    @php
        $finalScore = $result->finalScore ?? null;

        $scoreColorClass = 'text-rose-300';
        $scoreBarClass = 'bg-rose-400';
        $scoreBgClass = 'bg-rose-400/10 border-rose-400/20';
        $scoreLabel = 'Needs improvement';

        if (!is_null($finalScore)) {
            if ($finalScore >= 90) {
                $scoreColorClass = 'text-emerald-300';
                $scoreBarClass = 'bg-emerald-400';
                $scoreBgClass = 'bg-emerald-400/10 border-emerald-400/20';
                $scoreLabel = 'Excellent API quality';
            } elseif ($finalScore >= 70) {
                $scoreColorClass = 'text-cyan-300';
                $scoreBarClass = 'bg-cyan-400';
                $scoreBgClass = 'bg-cyan-400/10 border-cyan-400/20';
                $scoreLabel = 'Good API quality';
            } elseif ($finalScore >= 50) {
                $scoreColorClass = 'text-amber-300';
                $scoreBarClass = 'bg-amber-400';
                $scoreBgClass = 'bg-amber-400/10 border-amber-400/20';
                $scoreLabel = 'Average API quality';
            }
        }

        $bodyForStructure = $result->body ?? null;

        $buildJsonStructure = function ($data, $depth = 0) use (&$buildJsonStructure) {
            if ($depth > 3) {
                return [];
            }

            if (is_array($data)) {
                $isList = array_keys($data) === range(0, count($data) - 1);

                if ($isList) {
                    $firstItem = $data[0] ?? null;

                    return [[
                        'key' => '[0]',
                        'type' => is_array($firstItem) ? 'array/object' : gettype($firstItem),
                        'children' => is_array($firstItem) ? $buildJsonStructure($firstItem, $depth + 1) : [],
                    ]];
                }

                $items = [];
                foreach ($data as $key => $value) {
                    $type = is_array($value) ? ((array_keys($value) === range(0, count($value) - 1)) ? 'array' : 'object') : gettype($value);

                    $items[] = [
                        'key' => (string) $key,
                        'type' => $type,
                        'children' => is_array($value) ? $buildJsonStructure($value, $depth + 1) : [],
                    ];
                }

                return $items;
            }

            return [];
        };

        $jsonStructure = is_array($bodyForStructure) ? $buildJsonStructure($bodyForStructure) : [];

        $renderStructure = function ($items, $level = 0) use (&$renderStructure) {
            if (empty($items)) {
                return '';
            }

            $html = '<div class="space-y-2">';
            foreach ($items as $item) {
                $margin = $level > 0 ? 'ml-' . min($level * 4, 12) : '';
                $html .= '<div class="' . $margin . '">';
                $html .= '<div class="flex items-center gap-2 text-sm">';
                $html .= '<span class="text-cyan-300 font-medium">' . e($item['key']) . '</span>';
                $html .= '<span class="text-slate-500">—</span>';
                $html .= '<span class="text-slate-300">' . e($item['type']) . '</span>';
                $html .= '</div>';

                if (!empty($item['children'])) {
                    $html .= '<div class="mt-2 border-l border-white/10 pl-4">';
                    $html .= $renderStructure($item['children'], $level + 1);
                    $html .= '</div>';
                }

                $html .= '</div>';
            }
            $html .= '</div>';

            return $html;
        };
    @endphp

    <div class="mx-auto max-w-7xl px-6 py-10">
        <div class="mb-10 flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
            <div>
                <span class="inline-flex rounded-full border border-cyan-400/30 bg-cyan-400/10 px-3 py-1 text-xs font-semibold uppercase tracking-[0.2em] text-cyan-300">
                    PHP • Laravel • API Debugger
                </span>

                <h1 class="mt-4 text-4xl font-bold tracking-tight md:text-6xl">
                    API Inspector
                </h1>

                <p class="mt-4 max-w-3xl text-base text-slate-300 md:text-lg">
                    Analise qualquer endpoint com método HTTP, headers personalizados, body JSON e diagnóstico técnico visual.
                </p>
            </div>

            <div class="grid grid-cols-2 gap-4 md:grid-cols-4">
                <div class="rounded-2xl border border-white/10 bg-white/5 px-4 py-3">
                    <p class="text-xs uppercase tracking-wide text-slate-400">Métodos</p>
                    <p class="mt-1 text-lg font-semibold">GET • POST</p>
                </div>
                <div class="rounded-2xl border border-white/10 bg-white/5 px-4 py-3">
                    <p class="text-xs uppercase tracking-wide text-slate-400">Suporte</p>
                    <p class="mt-1 text-lg font-semibold">PUT • PATCH</p>
                </div>
                <div class="rounded-2xl border border-white/10 bg-white/5 px-4 py-3">
                    <p class="text-xs uppercase tracking-wide text-slate-400">Payload</p>
                    <p class="mt-1 text-lg font-semibold">JSON</p>
                </div>
                <div class="rounded-2xl border border-emerald-400/20 bg-emerald-400/10 px-4 py-3">
                    <p class="text-xs uppercase tracking-wide text-emerald-200">Objetivo</p>
                    <p class="mt-1 text-lg font-semibold text-emerald-300">Diagnóstico</p>
                </div>
            </div>
        </div>

        <div class="grid gap-8 xl:grid-cols-[1.15fr_0.85fr]">
            <div class="space-y-8">
                <div class="rounded-3xl border border-white/10 bg-white/5 p-6 shadow-2xl backdrop-blur">
                    <form action="{{ route('api-inspector.analyze') }}" method="POST" class="space-y-6">
                        @csrf

                        <div class="grid gap-4 lg:grid-cols-[1fr_220px]">
                            <div>
                                <label for="url" class="mb-2 block text-sm font-medium text-slate-200">
                                    URL da API
                                </label>
                                <input
                                    id="url"
                                    name="url"
                                    type="text"
                                    placeholder="https://api.github.com/users/octocat"
                                    value="{{ old('url', $formData['url'] ?? '') }}"
                                    class="w-full rounded-2xl border border-white/10 bg-slate-900 px-4 py-4 text-white outline-none transition focus:border-cyan-400"
                                >
                                @error('url')
                                    <p class="mt-2 text-sm text-rose-400">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="method" class="mb-2 block text-sm font-medium text-slate-200">
                                    Método HTTP
                                </label>
                                <select
                                    id="method"
                                    name="method"
                                    class="w-full rounded-2xl border border-white/10 bg-slate-900 px-4 py-4 text-white outline-none transition focus:border-cyan-400"
                                >
                                    @foreach(['GET', 'POST', 'PUT', 'PATCH', 'DELETE'] as $httpMethod)
                                        <option value="{{ $httpMethod }}" {{ old('method', $formData['method'] ?? 'GET') === $httpMethod ? 'selected' : '' }}>
                                            {{ $httpMethod }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('method')
                                    <p class="mt-2 text-sm text-rose-400">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="grid gap-6 lg:grid-cols-2">
                            <div>
                                <label for="headers" class="mb-2 block text-sm font-medium text-slate-200">
                                    Headers customizados
                                </label>
                                <textarea
                                    id="headers"
                                    name="headers"
                                    rows="8"
                                    placeholder="Authorization: Bearer seu-token&#10;Accept-Language: pt-BR"
                                    class="w-full rounded-2xl border border-white/10 bg-slate-900 px-4 py-4 text-white outline-none transition focus:border-cyan-400"
                                >{{ old('headers', $formData['headers'] ?? '') }}</textarea>
                                @error('headers')
                                    <p class="mt-2 text-sm text-rose-400">{{ $message }}</p>
                                @enderror
                                <p class="mt-2 text-xs text-slate-400">
                                    Use um header por linha no formato <span class="font-semibold text-slate-300">Chave: Valor</span>.
                                </p>
                            </div>

                            <div>
                                <label for="body" class="mb-2 block text-sm font-medium text-slate-200">
                                    Body JSON
                                </label>
                                <textarea
                                    id="body"
                                    name="body"
                                    rows="8"
                                    placeholder='{"name":"Monica","role":"developer"}'
                                    class="w-full rounded-2xl border border-white/10 bg-slate-900 px-4 py-4 text-white outline-none transition focus:border-cyan-400"
                                >{{ old('body', $formData['body'] ?? '') }}</textarea>
                                @error('body')
                                    <p class="mt-2 text-sm text-rose-400">{{ $message }}</p>
                                @enderror
                                <p class="mt-2 text-xs text-slate-400">
                                    Para este MVP, envie JSON válido em métodos como POST, PUT e PATCH.
                                </p>
                            </div>
                        </div>

                        <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
                            <div class="text-sm text-slate-400">
                                Ideal para testar APIs públicas, endpoints internos e payloads de integração.
                            </div>

                            <button
                                type="submit"
                                class="inline-flex items-center justify-center rounded-2xl bg-cyan-400 px-6 py-4 font-semibold text-slate-950 transition hover:scale-[1.02] hover:bg-cyan-300"
                            >
                                Executar análise
                            </button>
                        </div>
                    </form>
                </div>

                @isset($result)
                    <div class="space-y-6">
                        @if($result->error)
                            <div class="rounded-3xl border border-rose-400/20 bg-rose-400/10 p-6">
                                <h2 class="text-xl font-bold text-rose-300">Erro ao analisar API</h2>
                                <p class="mt-2 text-slate-200">{{ $result->error }}</p>
                            </div>
                        @else
                            <div class="rounded-3xl border {{ $scoreBgClass }} p-6 shadow-2xl">
                                <div class="flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
                                    <div>
                                        <p class="text-xs uppercase tracking-[0.3em] text-slate-400">
                                            API Quality Score
                                        </p>
                                        <div class="mt-3 flex items-end gap-3">
                                            <span class="text-6xl font-bold {{ $scoreColorClass }}">
                                                {{ $result->finalScore }}
                                            </span>
                                            <span class="pb-2 text-lg font-semibold text-slate-300">/100</span>
                                        </div>
                                        <p class="mt-3 text-base font-medium {{ $scoreColorClass }}">
                                            {{ $scoreLabel }}
                                        </p>
                                        <p class="mt-2 text-sm text-slate-300">
                                            Score calculado com base em performance, estrutura da resposta e qualidade técnica do endpoint.
                                        </p>
                                    </div>

                                    <div class="w-full max-w-md">
                                        <div class="mb-2 flex items-center justify-between text-sm text-slate-300">
                                            <span>Score geral</span>
                                            <span>{{ $result->finalScore }}%</span>
                                        </div>
                                        <div class="h-5 rounded-full bg-slate-900/80">
                                            <div
                                                class="h-5 rounded-full {{ $scoreBarClass }} transition-all duration-500"
                                                style="width: {{ $result->finalScore }}%"
                                            ></div>
                                        </div>

                                        <div class="mt-6 grid grid-cols-3 gap-3">
                                            <div class="rounded-2xl bg-slate-900/70 p-4">
                                                <p class="text-xs uppercase tracking-wide text-slate-500">Performance</p>
                                                <p class="mt-2 text-2xl font-bold text-cyan-300">{{ $result->scores['performance'] }}</p>
                                            </div>
                                            <div class="rounded-2xl bg-slate-900/70 p-4">
                                                <p class="text-xs uppercase tracking-wide text-slate-500">Structure</p>
                                                <p class="mt-2 text-2xl font-bold text-emerald-300">{{ $result->scores['structure'] }}</p>
                                            </div>
                                            <div class="rounded-2xl bg-slate-900/70 p-4">
                                                <p class="text-xs uppercase tracking-wide text-slate-500">Quality</p>
                                                <p class="mt-2 text-2xl font-bold text-fuchsia-300">{{ $result->scores['quality'] }}</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="grid gap-6 lg:grid-cols-4">
                                <div class="rounded-3xl border border-white/10 bg-white/5 p-6">
                                    <p class="text-sm text-slate-400">Status</p>
                                    <p class="mt-2 text-3xl font-bold">{{ $result->status }}</p>
                                </div>

                                <div class="rounded-3xl border border-white/10 bg-white/5 p-6">
                                    <p class="text-sm text-slate-400">Tempo de resposta</p>
                                    <p class="mt-2 text-3xl font-bold">{{ number_format($result->responseTimeMs, 2, ',', '.') }} ms</p>
                                </div>

                                <div class="rounded-3xl border border-white/10 bg-white/5 p-6">
                                    <p class="text-sm text-slate-400">Tamanho</p>
                                    <p class="mt-2 text-3xl font-bold">{{ number_format($result->payloadSizeBytes, 0, ',', '.') }} bytes</p>
                                </div>

                                <div class="rounded-3xl border border-white/10 bg-white/5 p-6">
                                    <p class="text-sm text-slate-400">Formato</p>
                                    <p class="mt-2 text-3xl font-bold">{{ $result->isJson ? 'JSON' : 'Texto' }}</p>
                                </div>
                            </div>

                            <div class="grid gap-6 lg:grid-cols-3">
                                <div class="rounded-3xl border border-white/10 bg-white/5 p-6">
                                    <h3 class="text-lg font-semibold">Scores</h3>

                                    <div class="mt-4 space-y-4">
                                        <div>
                                            <div class="mb-1 flex items-center justify-between text-sm">
                                                <span>Performance</span>
                                                <span>{{ $result->scores['performance'] }}/100</span>
                                            </div>
                                            <div class="h-3 rounded-full bg-slate-800">
                                                <div class="h-3 rounded-full bg-cyan-400" style="width: {{ $result->scores['performance'] }}%"></div>
                                            </div>
                                        </div>

                                        <div>
                                            <div class="mb-1 flex items-center justify-between text-sm">
                                                <span>Estrutura</span>
                                                <span>{{ $result->scores['structure'] }}/100</span>
                                            </div>
                                            <div class="h-3 rounded-full bg-slate-800">
                                                <div class="h-3 rounded-full bg-emerald-400" style="width: {{ $result->scores['structure'] }}%"></div>
                                            </div>
                                        </div>

                                        <div>
                                            <div class="mb-1 flex items-center justify-between text-sm">
                                                <span>Qualidade</span>
                                                <span>{{ $result->scores['quality'] }}/100</span>
                                            </div>
                                            <div class="h-3 rounded-full bg-slate-800">
                                                <div class="h-3 rounded-full bg-fuchsia-400" style="width: {{ $result->scores['quality'] }}%"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="rounded-3xl border border-white/10 bg-white/5 p-6 lg:col-span-2">
                                    <h3 class="text-lg font-semibold">API Diagnostics</h3>

                                    <div class="mt-4 grid gap-3">
                                        @foreach($result->insights as $insight)
                                            <div class="rounded-2xl border px-4 py-3 {{ $insight['type'] === 'success' ? 'border-emerald-400/20 bg-emerald-400/10 text-emerald-200' : 'border-amber-400/20 bg-amber-400/10 text-amber-200' }}">
                                                {{ $insight['message'] }}
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>

                            <div class="grid gap-6 lg:grid-cols-2">
                                <div class="rounded-3xl border border-white/10 bg-white/5 p-6">
                                    <h3 class="text-lg font-semibold">Headers da resposta</h3>

                                    <div class="mt-4 max-h-125 overflow-auto rounded-2xl bg-slate-900 p-4">
                                        @forelse($result->headers as $key => $value)
                                            <div class="border-b border-white/5 py-3">
                                                <p class="text-sm font-semibold text-cyan-300">{{ $key }}</p>
                                                <p class="mt-1 break-all text-sm text-slate-300">{{ $value }}</p>
                                            </div>
                                        @empty
                                            <p class="text-sm text-slate-400">Nenhum header encontrado.</p>
                                        @endforelse
                                    </div>
                                </div>

                                <div class="rounded-3xl border border-white/10 bg-white/5 p-6">
                                    <h3 class="text-lg font-semibold">Body da resposta</h3>

                                    <div class="mt-4 max-h-125 overflow-auto rounded-2xl bg-slate-900 p-4">
                                        @php
                                            $bodyOutput = is_array($result->body)
                                                ? json_encode($result->body, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)
                                                : (string) $result->body;
                                        @endphp

                                        <pre class="whitespace-pre-wrap wrap-break-words text-sm text-slate-300">{{ $bodyOutput }}</pre>
                                    </div>
                                </div>
                            </div>

                            <div class="grid gap-6 lg:grid-cols-2">
                                <div class="rounded-3xl border border-white/10 bg-white/5 p-6">
                                    <h3 class="text-lg font-semibold">Response Structure</h3>

                                    <div class="mt-4 rounded-2xl bg-slate-900 p-4">
                                        @if(!empty($jsonStructure))
                                            {!! $renderStructure($jsonStructure) !!}
                                        @else
                                            <p class="text-sm text-slate-400">
                                                Estrutura indisponível para respostas que não sejam JSON em formato de objeto/array.
                                            </p>
                                        @endif
                                    </div>
                                </div>

                                <div class="rounded-3xl border border-white/10 bg-white/5 p-6">
                                    <h3 class="text-lg font-semibold">Resumo técnico</h3>

                                    <div class="mt-4 grid gap-4 md:grid-cols-2">
                                        <div class="rounded-2xl bg-slate-900 p-4">
                                            <p class="text-sm text-slate-400">É JSON?</p>
                                            <p class="mt-2 text-xl font-bold">{{ $result->isJson ? 'Sim' : 'Não' }}</p>
                                        </div>

                                        <div class="rounded-2xl bg-slate-900 p-4">
                                            <p class="text-sm text-slate-400">Tem paginação?</p>
                                            <p class="mt-2 text-xl font-bold">{{ $result->hasPagination ? 'Sim' : 'Não' }}</p>
                                        </div>

                                        <div class="rounded-2xl bg-slate-900 p-4 md:col-span-2">
                                            <p class="text-sm text-slate-400">URL analisada</p>
                                            <p class="mt-2 break-all text-sm font-medium text-slate-200">{{ $result->url }}</p>
                                        </div>

                                        <div class="rounded-2xl bg-slate-900 p-4 md:col-span-2">
                                            <p class="text-sm text-slate-400">Faixa de status</p>
                                            <p class="mt-2 text-xl font-bold">
                                                {{ $result->status >= 200 && $result->status < 300 ? 'Sucesso' : 'Atenção' }}
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                @endisset
            </div>

            <aside class="space-y-8">
                @if(!empty($exampleApis) && count($exampleApis) > 0)
                    <div class="rounded-3xl border border-white/10 bg-white/5 p-6 shadow-2xl backdrop-blur">
                        <div class="mb-6">
                            <h2 class="text-xl font-semibold">Exemplos rápidos</h2>
                            <p class="mt-1 text-sm text-slate-400">
                                Preencha o formulário com endpoints prontos para testar.
                            </p>
                        </div>

                        <div class="space-y-4">
                            @foreach($exampleApis as $example)
                                <button
                                    type="button"
                                    data-url="{{ $example['url'] }}"
                                    data-method="{{ $example['method'] }}"
                                    data-body='@json($example["body"] ?? "")'
                                    data-headers='@json($example["headers"] ?? "")'
                                    onclick="fillExampleFromDataset(this)"
                                    class="w-full rounded-2xl border border-white/10 bg-slate-900 p-4 text-left transition hover:border-cyan-400/40 hover:bg-slate-800"
                                >
                                    <div class="flex items-center justify-between gap-3">
                                        <span class="font-semibold text-white">{{ $example['name'] }}</span>
                                        <span class="rounded-full border border-cyan-400/30 bg-cyan-400/10 px-2 py-1 text-xs font-semibold text-cyan-300">
                                            {{ $example['method'] }}
                                        </span>
                                    </div>

                                    <p class="mt-2 break-all text-sm text-slate-400">{{ $example['url'] }}</p>

                                    @if(!empty($example['description']))
                                        <p class="mt-3 text-sm text-slate-300">{{ $example['description'] }}</p>
                                    @endif
                                </button>
                            @endforeach
                        </div>
                    </div>
                @endif

                <div class="rounded-3xl border border-white/10 bg-white/5 p-6 shadow-2xl backdrop-blur">
                    <div class="mb-6 flex items-center justify-between gap-4">
                        <div>
                            <h2 class="text-xl font-semibold">Análises recentes</h2>
                            <p class="mt-1 text-sm text-slate-400">
                                Histórico salvo no banco para reuso rápido.
                            </p>
                        </div>

                        @if(!empty($recentAnalyses) && count($recentAnalyses) > 0)
                            <span class="rounded-full border border-white/10 bg-white/5 px-3 py-1 text-xs font-semibold text-slate-300">
                                {{ count($recentAnalyses) }} registros
                            </span>
                        @endif
                    </div>

                    @if(!empty($recentAnalyses) && count($recentAnalyses) > 0)
                        <div class="space-y-4">
                            @foreach($recentAnalyses as $analysis)
                                <div class="rounded-2xl border border-white/10 bg-slate-900 p-4">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="rounded-full border border-cyan-400/30 bg-cyan-400/10 px-2 py-1 text-xs font-semibold text-cyan-300">
                                            {{ $analysis->method }}
                                        </span>

                                        <span class="rounded-full border border-white/10 bg-white/5 px-2 py-1 text-xs font-semibold text-slate-300">
                                            {{ $analysis->status }}
                                        </span>

                                        <span class="rounded-full border border-emerald-400/20 bg-emerald-400/10 px-2 py-1 text-xs font-semibold text-emerald-300">
                                            Score {{ $analysis->final_score }}
                                        </span>
                                    </div>

                                    <p class="mt-3 break-all text-sm font-medium text-white">
                                        {{ $analysis->url }}
                                    </p>

                                    <div class="mt-3 flex flex-wrap gap-3 text-xs text-slate-400">
                                        <span>{{ number_format((float) $analysis->response_time_ms, 2, ',', '.') }} ms</span>
                                        <span>{{ number_format($analysis->payload_size_bytes, 0, ',', '.') }} bytes</span>
                                        <span>{{ $analysis->created_at?->format('d/m/Y H:i') }}</span>
                                    </div>

                                    <div class="mt-4 flex items-center justify-between gap-3">
                                        <div class="text-xs text-slate-400">
                                            {{ $analysis->is_json ? 'JSON válido' : 'Sem JSON válido' }} •
                                            {{ $analysis->has_pagination ? 'Com paginação' : 'Sem paginação' }}
                                        </div>

                                        <a
                                            href="{{ route('api-inspector.replay', $analysis->id) }}"
                                            class="inline-flex rounded-xl border border-white/10 bg-white/5 px-3 py-2 text-sm font-medium text-slate-200 transition hover:border-cyan-400/40 hover:text-white"
                                        >
                                            Reusar
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="rounded-2xl border border-dashed border-white/10 bg-slate-900 p-6 text-sm text-slate-400">
                            Nenhuma análise salva ainda. Execute sua primeira análise para começar o histórico.
                        </div>
                    @endif
                </div>
            </aside>
        </div>
    </div>

    <script type="text/javascript">
        function fillExample(url, method, body, headers) {
            document.getElementById('url').value = url || '';
            document.getElementById('method').value = method || 'GET';
            document.getElementById('body').value = body || '';
            document.getElementById('headers').value = headers || '';

            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        }

        function fillExampleFromDataset(button) {
            const url = button.dataset.url || '';
            const method = button.dataset.method || 'GET';
            let body = button.dataset.body || '';
            let headers = button.dataset.headers || '';

            try {
                const parsedBody = JSON.parse(body);
                if (typeof parsedBody === 'object' && parsedBody !== null) {
                    body = JSON.stringify(parsedBody, null, 2);
                } else if (parsedBody === '') {
                    body = '';
                }
            } catch (e) {}

            try {
                const parsedHeaders = JSON.parse(headers);
                if (typeof parsedHeaders === 'object' && parsedHeaders !== null && !Array.isArray(parsedHeaders)) {
                    headers = Object.entries(parsedHeaders)
                        .map(([key, value]) => `${key}: ${value}`)
                        .join('\n');
                } else if (parsedHeaders === '') {
                    headers = '';
                }
            } catch (e) {}

            fillExample(url, method, body, headers);
        }
    </script>
</body>
</html>