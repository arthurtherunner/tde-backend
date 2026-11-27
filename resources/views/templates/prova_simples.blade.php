<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Avaliação {{ $avaliacao->tipo }}</title>
    <style>{!! file_get_contents(resource_path('css/pdf/prova_simples.css')) !!}</style>
</head>
<body>
    <h1>{{ $avaliacao->curso->nome }}</h1>
    <h2>{{ $avaliacao->disciplina->nome }} - {{ $avaliacao->tipo }}</h2>

    <table class="cabecalho">
        <tr>
            <td>Aluno(a):</td>
            <td>Data: {{ $avaliacao->data_avaliacao->format('d/m/Y') }}</td>
        </tr>
        <tr>
            <td>Docente: {{ $avaliacao->docente }}</td>
            <td>Semestre: {{ $avaliacao->semestre }}</td>
        </tr>
        <tr>
            <td>Valor da avaliação: {{ number_format((float) $avaliacao->valor, 2, ',', '.') }}</td>
            <td>Nota:</td>
        </tr>
    </table>

    @php $numero = 1; @endphp

    @if ($multiplas->count() > 0)
        <div class="titulo-secao">Questões de múltipla escolha</div>
        @foreach ($multiplas as $questao)
            <div class="questao">
                <strong>{{ $numero++ }}.</strong>
                {!! nl2br(e($questao->descricao)) !!}
                <span class="valor">({{ number_format((float) $questao->pivot->valor, 2, ',', '.') }} pts)</span>
                @foreach ($questao->opcoes as $indice => $opcao)
                    <div class="opcao">( ) {{ chr(65 + $indice) }}) {{ $opcao->texto_opcao }}</div>
                @endforeach
            </div>
        @endforeach
    @endif

    @if ($abertas->count() > 0)
        <div class="titulo-secao">Questões abertas</div>
        @foreach ($abertas as $questao)
            <div class="questao">
                <strong>{{ $numero++ }}.</strong>
                {!! nl2br(e($questao->descricao)) !!}
                <span class="valor">({{ number_format((float) $questao->pivot->valor, 2, ',', '.') }} pts)</span>
                @for ($i = 0; $i < 5; $i++)
                    <div class="linha"></div>
                @endfor
            </div>
        @endforeach
    @endif
</body>
</html>