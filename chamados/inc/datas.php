<?php
// Avisos de datas comemorativas e campanhas de saúde (faixa exibida no topo do sistema, inclusive no login).
// Para desligar tudo, troque true por false.
const AVISOS_ATIVOS = true;
// Árvore de Natal no cabeçalho (de 1º de dezembro a 6 de janeiro). Troque true por false para desligar.
const ARVORE_NATAL = true;

// Cálculo da Páscoa (base para Carnaval e Sexta-feira Santa)
function pascoa(int $ano): DateTime {
  $a = $ano % 19; $b = intdiv($ano, 100); $c = $ano % 100; $d = intdiv($b, 4); $e = $b % 4;
  $f = intdiv($b + 8, 25); $g = intdiv($b - $f + 1, 3);
  $h = (19 * $a + $b - $d - $g + 15) % 30; $i = intdiv($c, 4); $k = $c % 4;
  $l = (32 + 2 * $e + 2 * $i - $h - $k) % 7; $m = intdiv($a + 11 * $h + 22 * $l, 451);
  $n = $h + $l - 7 * $m + 114;
  return new DateTime(sprintf('%04d-%02d-%02d', $ano, intdiv($n, 31), ($n % 31) + 1));
}

// Lista de avisos do ano. Cada aviso: de, ate, titulo, msg, cor, prio.
// prio 3 = data específica (vence a campanha do mês); prio 1 = campanha do mês inteiro.
function avisos_do_ano(int $ano): array {
  $L = [];
  $add = function (string $de, string $ate, string $titulo, string $msg, string $cor, int $prio) use (&$L) {
    $L[] = compact('de', 'ate', 'titulo', 'msg', 'cor', 'prio');
  };
  $f = fn(string $md) => "$ano-$md";

  // Campanhas do mês inteiro: mês => [título, mensagem, cor]
  $meses = [
    1  => ['Janeiro Branco', 'Mês de atenção à saúde mental. Cuidar de si também é parte do cuidado.', '#5b6b7b'],
    5  => ['Maio Amarelo', 'Mês de conscientização pela redução de acidentes de trânsito. Atenção salva vidas.', '#e0a100'],
    6  => ['Junho Vermelho', 'Mês de incentivo à doação de sangue. Doe sangue, salve vidas.', '#c62828'],
    7  => ['Julho Amarelo', 'Mês de combate às hepatites virais. Teste, vacine e trate.', '#e0a100'],
    8  => ['Agosto Dourado', 'Mês de incentivo ao aleitamento materno.', '#b8860b'],
    9  => ['Setembro Amarelo', 'Mês de prevenção ao suicídio. Falar é a melhor solução. Se precisar de ajuda, ligue 188 (CVV).', '#e0a100'],
    10 => ['Outubro Rosa', 'Mês de conscientização sobre o câncer de mama e o diagnóstico precoce.', '#d6336c'],
    11 => ['Novembro Azul', 'Mês de atenção à saúde do homem e à prevenção do câncer de próstata.', '#1d6ab0'],
    12 => ['Dezembro Vermelho', 'Mês de prevenção ao HIV/aids e a outras infecções sexualmente transmissíveis.', '#c62828'],
  ];
  foreach ($meses as $m => [$t, $msg, $cor]) {
    $mm = sprintf('%02d', $m);
    $add("$ano-$mm-01", date('Y-m-t', strtotime("$ano-$mm-01")), $t, $msg, $cor, 1);
  }

  // Datas específicas: [de (MM-DD), até (MM-DD ou null), título, mensagem, cor]
  $fixas = [
    ['01-01', null, 'Feliz Ano Novo!', 'Que o novo ano traga saúde, paz e muitas conquistas.', '#c0a46a'],
    ['03-08', null, 'Dia Internacional da Mulher', 'Nossa homenagem a todas as mulheres da nossa equipe e da nossa comunidade.', '#7b2d8b'],
    ['03-26', null, 'Dia Roxo · Conscientização sobre a epilepsia', 'Informação combate o preconceito e ajuda a salvar vidas.', '#7b2d8b'],
    ['04-07', null, 'Dia Mundial da Saúde', 'Saúde para todos: cuidar das pessoas é a nossa missão.', '#1d6ab0'],
    ['04-11', null, 'Dia Mundial da Doença de Parkinson', 'Informação e acolhimento fazem a diferença no cuidado.', '#1d6ab0'],
    ['04-21', null, 'Tiradentes', 'Feriado nacional. Bom descanso!', '#2e9e57'],
    ['04-23', null, 'Dia de São Jorge', 'Feriado estadual no Rio de Janeiro. Bom descanso!', '#2e9e57'],
    ['05-01', null, 'Dia do Trabalhador', 'Feriado nacional. Nosso reconhecimento a quem trabalha pela saúde.', '#2e9e57'],
    ['05-12', '05-20', 'Semana da Enfermagem', 'Homenagem aos profissionais de enfermagem que cuidam das pessoas todos os dias.', '#1d6ab0'],
    ['05-31', null, 'Dia Mundial sem Tabaco', 'Deixar de fumar é um dos melhores cuidados com a saúde.', '#2e9e57'],
    ['07-22', null, 'Dia Mundial do Cérebro', 'Cuidar do cérebro é cuidar da vida. Informação e prevenção fazem a diferença.', '#1d6ab0'],
    ['09-07', null, 'Independência do Brasil', 'Feriado nacional.', '#2e9e57'],
    ['09-21', null, 'Dia Mundial da Doença de Alzheimer', 'Informar e acolher: cuidar de quem cuida também importa.', '#7b2d8b'],
    ['10-12', null, 'Nossa Senhora Aparecida · Dia das Crianças', 'Feriado nacional.', '#2e9e57'],
    ['10-18', null, 'Dia do Médico', 'Nosso reconhecimento aos médicos que dedicam a vida ao cuidado.', '#1d6ab0'],
    ['10-29', null, 'Dia Mundial do AVC', 'Reconhecer os sinais e agir rápido salva vidas: ligue 192 (SAMU).', '#c62828'],
    ['11-02', null, 'Finados', 'Feriado nacional. Um dia de respeito e lembrança.', '#5b6b7b'],
    ['11-15', null, 'Proclamação da República', 'Feriado nacional.', '#2e9e57'],
    ['11-20', null, 'Dia Nacional de Zumbi e da Consciência Negra', 'Feriado nacional. Dia de reflexão e de respeito à diversidade.', '#2e9e57'],
    ['12-01', null, 'Dia Mundial de Luta contra a Aids', 'Informação, prevenção e respeito: juntos contra o preconceito.', '#c62828'],
    ['12-20', '12-25', 'Feliz Natal!', 'Que a data traga paz, saúde e união. Boas festas!', '#c62828'],
    ['12-26', '12-31', 'Boas festas!', 'Que ' . ($ano + 1) . ' seja um ano de saúde, paz e realizações.', '#c0a46a'],
  ];
  foreach ($fixas as [$de, $ate, $t, $msg, $cor]) $add($f($de), $f($ate ?? $de), $t, $msg, $cor, 3);

  // Datas que mudam a cada ano (calculadas a partir da Páscoa)
  $p = pascoa($ano);
  $d = fn(int $n) => (clone $p)->modify(($n >= 0 ? '+' : '') . $n . ' days')->format('Y-m-d');
  $add($d(-48), $d(-47), 'Carnaval', 'Bom descanso e aproveite com segurança!', '#7b2d8b', 3);
  $add($d(-2), $d(-2), 'Sexta-feira Santa', 'Feriado nacional. Bom descanso!', '#5b6b7b', 3);
  $add($d(0), $d(0), 'Feliz Páscoa!', 'Que seja um tempo de paz, renovação e esperança.', '#c0a46a', 3);

  return $L;
}

// Devolve o aviso que vale para o dia (a data específica vence a campanha do mês), ou null.
function aviso_do_dia(?string $hoje = null): ?array {
  $hoje = $hoje ?: date('Y-m-d');
  $melhor = null;
  foreach (avisos_do_ano((int)substr($hoje, 0, 4)) as $a) {
    if ($hoje < $a['de'] || $hoje > $a['ate']) continue;
    if ($melhor === null || $a['prio'] > $melhor['prio']) $melhor = $a;
  }
  return $melhor;
}

// Verdadeiro entre 1º de dezembro e 6 de janeiro.
function periodo_natalino(?string $hoje = null): bool {
  $md = substr($hoje ?: date('Y-m-d'), 5);   // 'MM-DD'
  return $md >= '12-01' || $md <= '01-06';
}
