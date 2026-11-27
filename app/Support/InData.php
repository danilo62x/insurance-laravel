<?php

namespace App\Support;

/**
 * Canonical mock data for the Insurance / Seguros template —
 * mirrors insurance/react src/data/{mock,products}.ts + lib/format.ts.
 *
 * Raw values (client names, policy numbers, amounts, dates) live here; human
 * labels render via the JS i18n bundle (product names, statuses, coverage keys,
 * claim types). The resolved arrays are serialized into the page (window.IN)
 * so the Alpine stores read the same source:
 *   in-insurance -> products / policies / quotes / claims / clients / payments
 *   in-quote-draft (public quote form draft) lives entirely in JS
 * Filtering / metrics / estimatePremium logic also lives in JS (window.inHelpers).
 */
class InData
{
    /** Product number prefix, by product type (mirrors PRODUCT_PREFIX). */
    private const PRODUCT_PREFIX = [
        'auto' => 'AUT',
        'vida' => 'VID',
        'residencial' => 'RES',
        'saude' => 'SAU',
        'viagem' => 'VIA',
    ];

    /** Coverage keys included per product (mirrors COVERAGE_BY_PRODUCT). */
    private const COVERAGE_BY_PRODUCT = [
        'auto' => ['collision', 'theft', 'thirdParty', 'glass', 'roadside'],
        'vida' => ['death', 'disability', 'seriousIllness', 'funeral'],
        'residencial' => ['fire', 'theft', 'electrical', 'water', 'civilLiability'],
        'saude' => ['consultations', 'hospital', 'exams', 'dental'],
        'viagem' => ['medical', 'baggage', 'cancellation', 'delay'],
    ];

    /** Curated Unsplash people portraits (IDs verificados). */
    private const IMG_PEOPLE = [
        '1500648767791-00dcc994a43e','1494790108377-be9c29b29330','1507003211169-0a1dd7228f2d',
        '1438761681033-6461ffad8d80','1633332755192-727a05c4013d','1573496359142-b8d87734a5a2',
    ];

    private static function imgHash(string $s): int
    {
        $h = 0;
        for ($i = 0, $len = strlen($s); $i < $len; $i++) {
            $h = ($h * 31 + ord($s[$i])) & 0xFFFFFFFF;
        }
        return $h;
    }

    private static function unsplash(string $id, int $w, int $h): string
    {
        return "https://images.unsplash.com/photo-{$id}?w={$w}&h={$h}&fit=crop&q=70&auto=format";
    }

    private static function av(int $seed): string
    {
        $ids = self::IMG_PEOPLE;
        return self::unsplash($ids[self::imgHash("client-{$seed}") % count($ids)], 96, 96);
    }

    /** ISO date (Y-m-d) for `n` days from now (negative = past). */
    private static function dayOffset(int $n): string
    {
        $d = new \DateTime();
        $d->modify(($n >= 0 ? '+' : '-').abs($n).' days');
        return $d->format('Y-m-d');
    }

    // ── Products (5) ──────────────────────────────────────────────────────

    /** @return list<array<string,mixed>> */
    public static function products(): array
    {
        return [
            [
                'type' => 'auto', 'slug' => 'auto', 'icon' => 'car', 'color' => '#465fff',
                'premiumFrom' => 89, 'premiumTo' => 320,
                'coverages' => [
                    ['key' => 'collision', 'limit' => 80000],
                    ['key' => 'theft', 'limit' => 80000],
                    ['key' => 'thirdParty', 'limit' => 100000],
                    ['key' => 'glass', 'limit' => null],
                    ['key' => 'roadside', 'limit' => null],
                ],
                'benefits' => 4, 'faqCount' => 4,
            ],
            [
                'type' => 'vida', 'slug' => 'vida', 'icon' => 'shield-check', 'color' => '#12b76a',
                'premiumFrom' => 39, 'premiumTo' => 240,
                'coverages' => [
                    ['key' => 'death', 'limit' => 300000],
                    ['key' => 'disability', 'limit' => 300000],
                    ['key' => 'seriousIllness', 'limit' => 100000],
                    ['key' => 'funeral', 'limit' => 15000],
                ],
                'benefits' => 4, 'faqCount' => 4,
            ],
            [
                'type' => 'residencial', 'slug' => 'residencial', 'icon' => 'home', 'color' => '#f79009',
                'premiumFrom' => 29, 'premiumTo' => 180,
                'coverages' => [
                    ['key' => 'fire', 'limit' => 250000],
                    ['key' => 'theft', 'limit' => 50000],
                    ['key' => 'electrical', 'limit' => 20000],
                    ['key' => 'water', 'limit' => 30000],
                    ['key' => 'civilLiability', 'limit' => 50000],
                ],
                'benefits' => 4, 'faqCount' => 4,
            ],
            [
                'type' => 'saude', 'slug' => 'saude', 'icon' => 'heart-pulse', 'color' => '#f04438',
                'premiumFrom' => 149, 'premiumTo' => 890,
                'coverages' => [
                    ['key' => 'consultations', 'limit' => null],
                    ['key' => 'hospital', 'limit' => 500000],
                    ['key' => 'exams', 'limit' => null],
                    ['key' => 'dental', 'limit' => 20000],
                ],
                'benefits' => 4, 'faqCount' => 4,
            ],
            [
                'type' => 'viagem', 'slug' => 'viagem', 'icon' => 'plane', 'color' => '#0ba5ec',
                'premiumFrom' => 19, 'premiumTo' => 160,
                'coverages' => [
                    ['key' => 'medical', 'limit' => 250000],
                    ['key' => 'baggage', 'limit' => 8000],
                    ['key' => 'cancellation', 'limit' => 15000],
                    ['key' => 'delay', 'limit' => 2000],
                ],
                'benefits' => 4, 'faqCount' => 4,
            ],
        ];
    }

    // ── Clients (18) ──────────────────────────────────────────────────────

    /** [name, kind, city, uf] — mirrors CLIENT_SEED. */
    private const CLIENT_SEED = [
        ['Mariana Alves', 'pf', 'São Paulo', 'SP'],
        ['Rafael Teixeira', 'pf', 'Campinas', 'SP'],
        ['Construtora Horizonte Ltda', 'pj', 'São Paulo', 'SP'],
        ['Juliana Castro', 'pf', 'Rio de Janeiro', 'RJ'],
        ['Pedro Henrique Lima', 'pf', 'Belo Horizonte', 'MG'],
        ['Fernanda Moreira', 'pf', 'Curitiba', 'PR'],
        ['TechNova Sistemas S.A.', 'pj', 'Florianópolis', 'SC'],
        ['Lucas Barbosa', 'pf', 'Porto Alegre', 'RS'],
        ['Camila Ribeiro', 'pf', 'Salvador', 'BA'],
        ['Gustavo Pereira', 'pf', 'Recife', 'PE'],
        ['Padaria Pão Dourado ME', 'pj', 'São Paulo', 'SP'],
        ['Beatriz Cardoso', 'pf', 'Fortaleza', 'CE'],
        ['André Nogueira', 'pf', 'Brasília', 'DF'],
        ['Patrícia Fonseca', 'pf', 'Goiânia', 'GO'],
        ['Logística Sul Express Ltda', 'pj', 'Joinville', 'SC'],
        ['Thiago Martins', 'pf', 'Santos', 'SP'],
        ['Vanessa Duarte', 'pf', 'Niterói', 'RJ'],
        ['Marcelo Antunes', 'pf', 'Uberlândia', 'MG'],
    ];

    private static function handle(string $name): string
    {
        $h = strtolower($name);
        $h = preg_replace('/[^a-z]+/', '.', $h);
        return trim($h, '.');
    }

    /** @return list<array<string,mixed>> */
    public static function clients(): array
    {
        $out = [];
        foreach (self::CLIENT_SEED as $i => $seed) {
            [$name, $kind, $city, $uf] = $seed;
            $id = $i + 1;
            $handle = self::handle($name);
            $first = explode('.', $handle)[0];
            $out[] = [
                'id' => $id,
                'name' => $name,
                'kind' => $kind,
                'email' => $kind === 'pj' ? "contato@{$first}.com.br" : "{$handle}@email.com",
                'phone' => sprintf('(%d) 9%d-%d', 11 + ($i % 80), 1000 + $i * 137, (4000 + $i * 211) % 10000),
                'document' => $kind === 'pj'
                    ? sprintf('%d.%d.%d/0001-%d', 12 + $i, (345 + $i) % 1000, (678 + $i * 7) % 1000, (10 + $i) % 100)
                    : sprintf('%d.%d.%d-%d', 100 + $i, (234 + $i * 3) % 1000, (567 + $i * 5) % 1000, (10 + $i) % 100),
                'city' => $city,
                'uf' => $uf,
                'since' => self::dayOffset(-(120 + $i * 47)),
                'avatar' => $kind === 'pf' ? self::av($id) : null,
            ];
        }
        return $out;
    }

    // ── Policies (30) ─────────────────────────────────────────────────────

    /** @return list<array<string,mixed>> */
    private static function buildInstallments(float $premium, string $startDate, int $count, int $paidCount): array
    {
        $each = round(($premium / $count) * 100) / 100;
        $out = [];
        for ($i = 0; $i < $count; $i++) {
            $d = new \DateTime($startDate);
            $d->modify("+{$i} months");
            $out[] = [
                'number' => $i + 1,
                'dueDate' => $d->format('Y-m-d'),
                'amount' => $each,
                'paid' => $i < $paidCount,
            ];
        }
        return $out;
    }

    /** [product, clientId, status, annualPremium, insuredAmount, startOffsetDays, installments, paid] */
    private const POLICY_SEED = [
        ['auto', 1, 'ativa', 2480, 82000, -210, 12, 7],
        ['auto', 2, 'ativa', 3120, 105000, -150, 12, 5],
        ['auto', 5, 'pendente', 2760, 91000, -8, 12, 0],
        ['auto', 8, 'ativa', 1980, 64000, -300, 12, 10],
        ['auto', 13, 'vencida', 2240, 73000, -400, 12, 12],
        ['auto', 16, 'ativa', 3560, 128000, -95, 12, 3],
        ['auto', 18, 'cancelada', 2100, 68000, -260, 12, 4],
        ['vida', 1, 'ativa', 1440, 300000, -180, 12, 6],
        ['vida', 4, 'ativa', 960, 200000, -120, 12, 4],
        ['vida', 6, 'ativa', 2280, 500000, -340, 12, 11],
        ['vida', 9, 'pendente', 1080, 250000, -5, 12, 0],
        ['vida', 12, 'ativa', 720, 150000, -220, 12, 7],
        ['vida', 17, 'vencida', 1320, 280000, -395, 12, 12],
        ['residencial', 3, 'ativa', 1680, 450000, -160, 12, 5],
        ['residencial', 4, 'ativa', 540, 180000, -90, 12, 3],
        ['residencial', 10, 'ativa', 960, 320000, -280, 12, 9],
        ['residencial', 11, 'pendente', 1320, 400000, -12, 12, 0],
        ['residencial', 14, 'ativa', 720, 240000, -200, 12, 6],
        ['residencial', 16, 'cancelada', 600, 200000, -310, 12, 5],
        ['saude', 4, 'ativa', 5280, 500000, -140, 12, 5],
        ['saude', 7, 'ativa', 9600, 800000, -260, 12, 9],
        ['saude', 12, 'ativa', 3480, 400000, -70, 12, 2],
        ['saude', 15, 'ativa', 7200, 600000, -190, 12, 6],
        ['saude', 17, 'pendente', 4200, 450000, -3, 12, 0],
        ['viagem', 2, 'vencida', 480, 250000, -120, 1, 1],
        ['viagem', 6, 'ativa', 720, 250000, -40, 1, 1],
        ['viagem', 9, 'ativa', 540, 250000, -20, 1, 1],
        ['viagem', 13, 'ativa', 960, 250000, -60, 1, 1],
        ['viagem', 16, 'cancelada', 420, 250000, -200, 1, 0],
        ['viagem', 18, 'ativa', 600, 250000, -15, 1, 1],
    ];

    /** @return list<array<string,mixed>> */
    public static function policies(): array
    {
        $out = [];
        foreach (self::POLICY_SEED as $i => $seed) {
            [$product, $clientId, $status, $premium, $insuredAmount, $startOff, $count, $paid] = $seed;
            $startDate = self::dayOffset($startOff);
            $end = new \DateTime($startDate);
            $end->modify('+1 year');
            $id = $i + 1;
            $out[] = [
                'id' => $id,
                'number' => sprintf('%s-2024-%05d', self::PRODUCT_PREFIX[$product], 100 + $id),
                'product' => $product,
                'clientId' => $clientId,
                'startDate' => $startDate,
                'endDate' => $end->format('Y-m-d'),
                'status' => $status,
                'premium' => $premium,
                'insuredAmount' => $insuredAmount,
                'installments' => self::buildInstallments($premium, $startDate, $count, $paid),
                'coverages' => self::COVERAGE_BY_PRODUCT[$product],
            ];
        }
        return $out;
    }

    // ── Quotes (20, across pipeline) ──────────────────────────────────────

    /** [product, clientId|null, leadName, stage, estimatedPremium, insuredAmount, createdOffset, summary] */
    private const QUOTE_SEED = [
        ['auto', null, 'Carlos Eduardo', 'nova', 2890, 95000, -2, 'Honda Civic 2022'],
        ['auto', 1, 'Mariana Alves', 'nova', 3240, 110000, -1, 'Toyota Corolla 2023'],
        ['auto', null, 'Sandra Mello', 'enviada', 2150, 70000, -5, 'VW Polo 2021'],
        ['auto', 5, 'Pedro Henrique Lima', 'aceita', 2760, 91000, -9, 'Jeep Renegade 2020'],
        ['auto', null, 'Roberto Dias', 'recusada', 4100, 150000, -14, 'BMW 320i 2022'],
        ['vida', null, 'Aline Souza', 'nova', 1180, 250000, -1, 'Vida individual 38 anos'],
        ['vida', 4, 'Juliana Castro', 'enviada', 960, 200000, -4, 'Vida + invalidez'],
        ['vida', null, 'Marcos Vinícius', 'enviada', 1640, 350000, -6, 'Vida familiar'],
        ['vida', 9, 'Camila Ribeiro', 'aceita', 1080, 250000, -11, 'Vida individual 41 anos'],
        ['vida', null, 'Helena Castro', 'recusada', 2200, 500000, -18, 'Vida premium'],
        ['residencial', null, 'Eduardo Ramos', 'nova', 880, 300000, -3, 'Apto 75m² SP'],
        ['residencial', 3, 'Construtora Horizonte Ltda', 'enviada', 1680, 450000, -7, 'Casa 180m²'],
        ['residencial', 14, 'Patrícia Fonseca', 'aceita', 720, 240000, -10, 'Apto 60m² GO'],
        ['residencial', null, 'Bruno Carvalho', 'recusada', 1240, 380000, -20, 'Casa 150m²'],
        ['saude', null, 'Tatiane Lopes', 'nova', 4800, 500000, -2, 'Plano família 4 vidas'],
        ['saude', 7, 'TechNova Sistemas S.A.', 'enviada', 28800, 800000, -8, 'Empresarial 12 vidas'],
        ['saude', 12, 'Beatriz Cardoso', 'aceita', 3480, 400000, -13, 'Plano individual'],
        ['viagem', null, 'Diego Fernandes', 'nova', 540, 250000, -1, 'Europa 15 dias'],
        ['viagem', 6, 'Fernanda Moreira', 'aceita', 720, 250000, -6, 'EUA 21 dias'],
        ['viagem', null, 'Larissa Pinto', 'enviada', 480, 250000, -4, 'América do Sul 10 dias'],
    ];

    /** @return list<array<string,mixed>> */
    public static function quotes(): array
    {
        $out = [];
        foreach (self::QUOTE_SEED as $i => $seed) {
            [$product, $clientId, $leadName, $stage, $estimatedPremium, $insuredAmount, $createdOff, $summary] = $seed;
            $id = $i + 1;
            $first = explode('.', self::handle($leadName))[0];
            $out[] = [
                'id' => $id,
                'ref' => sprintf('COT-2024-%04d', 40 + $id),
                'product' => $product,
                'clientId' => $clientId,
                'leadName' => $leadName,
                'leadEmail' => "{$first}@email.com",
                'stage' => $stage,
                'estimatedPremium' => $estimatedPremium,
                'insuredAmount' => $insuredAmount,
                'createdAt' => self::dayOffset($createdOff),
                'summary' => $summary,
            ];
        }
        return $out;
    }

    // ── Claims (16, across statuses, with timelines) ──────────────────────

    /** @return list<array<string,mixed>> */
    private static function timeline(string $status, int $incidentOffset): array
    {
        $base = $incidentOffset;
        $events = [['status' => 'registrado', 'date' => self::dayOffset($base), 'note' => 'opened']];
        $order = ['aberto', 'analise', 'aprovado', 'pago'];
        $negado = ['aberto', 'analise', 'negado'];
        if ($status === 'negado') {
            $path = $negado;
        } else {
            $idx = array_search($status, $order, true);
            $path = array_slice($order, 0, ($idx === false ? 0 : $idx) + 1);
        }
        $cursor = $base + 1;
        foreach ($path as $s) {
            $events[] = ['status' => $s, 'date' => self::dayOffset($cursor), 'note' => $s];
            $cursor += 2 + ($cursor % 3);
        }
        return $events;
    }

    /** [product, policyId, clientId, type, incidentOffset, amount, status, docs] */
    private const CLAIM_SEED = [
        ['auto', 1, 1, 'collision', -3, 8400, 'aberto', ['BO_001.pdf', 'fotos_veiculo.zip']],
        ['auto', 2, 2, 'theft', -12, 105000, 'analise', ['BO_furto.pdf', 'chaveiro.pdf']],
        ['auto', 4, 8, 'glass', -25, 1200, 'pago', ['nota_vidracaria.pdf']],
        ['auto', 6, 16, 'collision', -8, 15600, 'aprovado', ['BO_colisao.pdf', 'orcamento.pdf']],
        ['auto', 1, 1, 'thirdParty', -40, 22000, 'negado', ['BO_terceiro.pdf']],
        ['vida', 10, 6, 'seriousIllness', -18, 100000, 'analise', ['laudo_medico.pdf', 'exames.pdf']],
        ['vida', 8, 1, 'disability', -55, 150000, 'pago', ['laudo_invalidez.pdf', 'inss.pdf']],
        ['vida', 9, 4, 'funeral', -30, 15000, 'aprovado', ['certidao.pdf']],
        ['residencial', 14, 3, 'fire', -6, 45000, 'aberto', ['BO_incendio.pdf', 'fotos.zip']],
        ['residencial', 16, 10, 'water', -22, 8200, 'analise', ['laudo_vazamento.pdf']],
        ['residencial', 15, 4, 'theft', -48, 18000, 'pago', ['BO_furto.pdf', 'lista_bens.pdf']],
        ['residencial', 18, 14, 'electrical', -15, 6400, 'aprovado', ['orcamento_eletrica.pdf']],
        ['saude', 20, 4, 'hospital', -10, 32000, 'aberto', ['guia_internacao.pdf']],
        ['saude', 21, 7, 'exams', -28, 4800, 'pago', ['notas_exames.pdf']],
        ['saude', 23, 15, 'hospital', -45, 58000, 'aprovado', ['relatorio_alta.pdf', 'notas.pdf']],
        ['viagem', 26, 6, 'medical', -20, 9600, 'analise', ['atendimento_exterior.pdf', 'recibos.pdf']],
    ];

    /** @return list<array<string,mixed>> */
    public static function claims(): array
    {
        $out = [];
        foreach (self::CLAIM_SEED as $i => $seed) {
            [$product, $policyId, $clientId, $type, $incidentOff, $amount, $status, $documents] = $seed;
            $out[] = [
                'id' => $i + 1,
                'number' => sprintf('SIN-2024-%04d', $i + 1),
                'policyId' => $policyId,
                'product' => $product,
                'clientId' => $clientId,
                'type' => $type,
                'date' => self::dayOffset($incidentOff),
                'amount' => $amount,
                'status' => $status,
                'documents' => $documents,
                'timeline' => self::timeline($status, $incidentOff),
            ];
        }
        return $out;
    }

    // ── Payments (premiums + commissions) ─────────────────────────────────

    /** @return list<array<string,mixed>> */
    public static function payments(): array
    {
        $out = [];
        $payId = 0;
        $now = time();
        foreach (self::policies() as $policy) {
            foreach ($policy['installments'] as $inst) {
                $overdue = !$inst['paid'] && strtotime($inst['dueDate']) < $now;
                $out[] = [
                    'id' => ++$payId,
                    'kind' => 'premio',
                    'policyId' => $policy['id'],
                    'clientId' => $policy['clientId'],
                    'date' => $inst['dueDate'],
                    'amount' => $inst['amount'],
                    'status' => $inst['paid'] ? 'pago' : ($overdue ? 'atrasado' : 'pendente'),
                ];
                if ($inst['paid']) {
                    $out[] = [
                        'id' => ++$payId,
                        'kind' => 'comissao',
                        'policyId' => $policy['id'],
                        'clientId' => $policy['clientId'],
                        'date' => $inst['dueDate'],
                        'amount' => round($inst['amount'] * 0.15 * 100) / 100,
                        'status' => 'pago',
                    ];
                }
            }
        }
        return $out;
    }

    // ── Premium / claims monthly series (last 12 months) ──────────────────

    /** @return list<array<string,mixed>> */
    public static function premiumSeries(): array
    {
        $pts = [];
        $now = new \DateTime();
        $basePremium = [182, 196, 174, 210, 233, 221, 248, 262, 255, 281, 297, 312];
        $baseClaims = [98, 112, 86, 134, 121, 142, 118, 156, 139, 168, 151, 173];
        for ($i = 11; $i >= 0; $i--) {
            $d = new \DateTime();
            $d->setDate((int) $now->format('Y'), (int) $now->format('n') - $i, 1);
            $idx = 11 - $i;
            $pts[] = [
                'date' => $d->format('Y-m-d'),
                'premium' => $basePremium[$idx] * 1000,
                'claims' => $baseClaims[$idx] * 1000,
            ];
        }
        return $pts;
    }
}
