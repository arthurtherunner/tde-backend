<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Avaliação {{ $avaliacao->tipo }}</title>
    <style>{!! file_get_contents(resource_path('css/pdf/prova_formal.css')) !!}</style>
</head>
<body>
    <div class="topo">
        <div class="instituicao">CENTRO UNIVERSITÁRIO NOBRE - UNIFAN</div>
        <div class="titulo">
            {{ mb_strtoupper($avaliacao->tipo) }} - {{ mb_strtoupper($avaliacao->disciplina->nome) }}
        </div>
        <div>{{ $avaliacao->curso->nome }}</div>
    </div>

    <table class="dados">
        <tr>
            <td colspan="2">Aluno(a):</td>
        </tr>
        <tr>
            <td>Docente: {{ $avaliacao->docente }}</td>
            <td>Semestre: {{ $avaliacao->semestre }}</td>
        </tr>
        <tr>
            <td>Data da avaliação: {{ $avaliacao->data_avaliacao->format('d/m/Y') }}</td>
            <td>Valor: {{ number_format((float) $avaliacao->valor, 2, ',', '.') }} | Nota:</td>
        </tr>
    </table>

    <div class="instrucoes">
        <strong>Instruções</strong>
        <ul>
            <li>Leia atentamente cada questão antes de responder.</li>
            <li>Use caneta azul ou preta.</li>
            <li>Nas questões de múltipla escolha, marque apenas uma alternativa.</li>
            <li>Não é permitido o uso de aparelhos eletrônicos.</li>
        </ul>
    </div>

    @php $numero = 1; @endphp

    @if ($multiplas->count() > 0)
        <div class="secao">PARTE I - Questões de múltipla escolha</div>
        @foreach ($multiplas as $questao)
            <div class="questao">
                <span class="valor">{{ number_format((float) $questao->pivot->valor, 2, ',', '.') }} pts</span>
                <strong>Questão {{ $numero++ }}.</strong>
                {!! nl2br(e($questao->descricao)) !!}
                @foreach ($questao->opcoes as $indice => $opcao)
                    <div class="opcao">( ) {{ chr(65 + $indice) }}) {{ $opcao->texto_opcao }}</div>
                @endforeach
            </div>
        @endforeach
    @endif

    @if ($abertas->count() > 0)
        <div class="secao">PARTE II - Questões abertas</div>
        @foreach ($abertas as $questao)
            <div class="questao">
                <span class="valor">{{ number_format((float) $questao->pivot->valor, 2, ',', '.') }} pts</span>
                <strong>Questão {{ $numero++ }}.</strong>
                {!! nl2br(e($questao->descricao)) !!}
                @for ($i = 0; $i < 6; $i++)
                    <div class="linha"></div>
                @endfor
            </div>
        @endforeach
    @endif

    <div class="rodape">
        Elaborada em {{ $avaliacao->data_elaboracao->format('d/m/Y') }} por {{ $avaliacao->autor->nome }}
    </div>
</body>
</html>