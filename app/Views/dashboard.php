<?php
// Formato de fecha segun el idioma activo (en vez de arreglos de dias/meses
// en espanol codificados a mano) -- asi "hoy" sale en ingles o espanol solo.
$formateadorFecha = new IntlDateFormatter(service('language')->getLocale(), IntlDateFormatter::FULL, IntlDateFormatter::NONE);
$hoy = $formateadorFecha->format(time());

if (!function_exists('tiempoRelativo')) {
    function tiempoRelativo($fecha)
    {
        $diff = time() - strtotime($fecha);
        if ($diff < 60) return lang('Dashboard.JustNow');
        if ($diff < 3600) return str_replace('{n}', (string) floor($diff / 60), lang('Dashboard.MinAgo'));
        if ($diff < 86400) return str_replace('{n}', (string) floor($diff / 3600), lang('Dashboard.HoursAgo'));
        return str_replace('{n}', (string) floor($diff / 86400), lang('Dashboard.DaysAgo'));
    }
}

// Mini grafico de linea (SVG) para las tarjetas KPI.
if (!function_exists('sparklineSvg')) {
    function sparklineSvg(array $valores): string
    {
        $valores = array_values($valores);
        $n = count($valores);
        if ($n < 2) {
            return '';
        }
        $max = max(1, max($valores));
        $w = 120; $h = 36;
        $pts = [];
        foreach ($valores as $i => $v) {
            $pts[] = round($i * $w / ($n - 1), 1) . ',' . round($h - 3 - ($v / $max) * ($h - 8), 1);
        }
        return '<svg viewBox="0 0 ' . $w . ' ' . $h . '" class="h-9 w-28" fill="none" preserveAspectRatio="none">'
            . '<polyline points="' . implode(' ', $pts) . '" stroke="rgba(255,255,255,.85)" stroke-width="2" stroke-linejoin="round" stroke-linecap="round"/></svg>';
    }
}

$diaHoy = (int) date('j');
$emitidos = $porEstado['E'];
$cancelados = $porEstado['C'];
$totalEstados = max(1, $emitidos + $cancelados);

$tiles = [
    ['from-blue-500 to-blue-600',       lang('Dashboard.CertificatesToday'), $certificadosHoy,       str_replace('{n}', number_format($certificadosMes), lang('Dashboard.OfMonth')), array_slice($porDia, 0, $diaHoy, true), 'M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z'],
    ['from-emerald-500 to-emerald-600', lang('Dashboard.CertificatesMonth'), $certificadosMes,    ($crecimientoCertificados !== null ? ($crecimientoCertificados >= 0 ? '▲ ' : '▼ ') . abs($crecimientoCertificados) . '% ' . lang('Dashboard.VsLastMonth') : ''), array_slice($porDia, 0, $diaHoy, true), 'M3 3v18h18M7 15l4-6 4 3 4-7'],
    ['from-amber-500 to-orange-500',    lang('Dashboard.CertificatesIssued'), $totalCertificados,  number_format($cancelados) . ' ' . strtolower(lang('Dashboard.Cancelled')), array_column($porMesLargo, 'total'), 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z'],
    ['from-sky-500 to-cyan-600',        lang('Dashboard.ExpiringSoon30'),     $certificadosPorVencer, lang('Dashboard.Next30Days'), [], 'M12 6v6l4 2m6-2a10 10 0 11-20 0 10 10 0 0120 0z'],
    ['from-pink-500 to-rose-600',       lang('Dashboard.RegisteredStudents'), $totalEstudiantes,     number_format($estudiantesNuevosMes) . ' ' . strtolower(lang('Dashboard.NewStudents')), [], 'M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0z'],
    ['from-teal-500 to-cyan-700',       lang('Dashboard.ActiveCourses'),      $totalCursos,          '', [], 'M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25'],
];
?>
<div class="p-4 md:p-6">

  <!-- Titulo + accion principal -->
  <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
    <div>
      <h1 class="text-2xl font-bold text-brand-900"><?= lang('Dashboard.Welcome') ?> <?= esc($nombre) ?></h1>
      <p class="text-sm text-gray-500"><?= lang('Dashboard.Subtitle') ?> · <?= esc($hoy) ?></p>
    </div>
    <?php if (in_array('certificados.ver', session()->get('permisos') ?? [], true)) { ?>
    <a href="/certificados" class="inline-flex w-fit items-center gap-2 rounded-lg bg-amber-500 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-amber-600">
      <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
      <?= lang('Dashboard.CreateCertificate') ?>
    </a>
    <?php } ?>
  </div>

  <!-- Tarjetas KPI -->
  <div class="mt-5 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6">
    <?php foreach ($tiles as [$grad, $label, $valor, $sub, $serie, $ico]) { ?>
    <div class="relative overflow-hidden rounded-xl bg-gradient-to-br <?= $grad ?> p-4 text-white shadow-md">
      <div class="flex items-start justify-between gap-2">
        <p class="text-sm font-semibold leading-tight"><?= esc($label) ?></p>
        <span class="flex h-9 w-9 flex-shrink-0 items-center justify-center rounded-lg bg-white/20">
          <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6"><path stroke-linecap="round" stroke-linejoin="round" d="<?= $ico ?>"/></svg>
        </span>
      </div>
      <div class="mt-2 flex items-end justify-between">
        <p class="text-3xl font-bold"><?= number_format($valor) ?></p>
        <?= $serie ? sparklineSvg($serie) : '' ?>
      </div>
      <p class="mt-1 min-h-[1rem] text-xs text-white/80"><?= esc($sub) ?></p>
    </div>
    <?php } ?>
  </div>

  <!-- Grafico diario + estado + categorias -->
  <div class="mt-6 grid grid-cols-1 gap-4 lg:grid-cols-3">
    <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-200">
      <h2 class="text-sm font-semibold text-gray-800"><?= lang('Dashboard.DailyIssuance') ?>
        <span class="text-xs font-normal text-gray-400">(<?= date('m/Y') ?>)</span></h2>
      <div class="mt-3 h-64"><canvas id="chartDiario"></canvas></div>
    </div>

    <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-200">
      <h2 class="text-sm font-semibold text-gray-800"><?= lang('Dashboard.StatusBreakdown') ?></h2>
      <div class="mt-3 flex items-center gap-4">
        <div class="relative h-44 w-44 flex-shrink-0">
          <canvas id="chartEstado"></canvas>
          <div class="pointer-events-none absolute inset-0 flex flex-col items-center justify-center">
            <span class="text-2xl font-bold text-brand-900"><?= number_format($emitidos + $cancelados) ?></span>
            <span class="text-xs text-gray-400"><?= lang('Dashboard.TotalLabel') ?></span>
          </div>
        </div>
        <ul class="flex-1 space-y-3 text-sm">
          <li class="flex items-center justify-between gap-2"><span class="flex items-center gap-2"><span class="h-2.5 w-2.5 rounded-full bg-blue-600"></span><?= lang('Dashboard.Issued') ?></span><span class="font-semibold"><?= round($emitidos * 100 / $totalEstados) ?>%</span></li>
          <li class="flex items-center justify-between gap-2"><span class="flex items-center gap-2"><span class="h-2.5 w-2.5 rounded-full bg-rose-500"></span><?= lang('Dashboard.Cancelled') ?></span><span class="font-semibold"><?= round($cancelados * 100 / $totalEstados) ?>%</span></li>
        </ul>
      </div>
    </div>

    <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-200">
      <h2 class="text-sm font-semibold text-gray-800"><?= lang('Dashboard.ByCategory') ?></h2>
      <?php if (empty($porCategoria)) { ?>
      <p class="mt-6 text-center text-sm text-gray-400"><?= lang('Dashboard.NoData') ?></p>
      <?php } else { $maxCat = max(1, max(array_map(fn ($c) => (int) $c->total, $porCategoria))); ?>
      <div class="mt-4 space-y-4">
        <?php foreach ($porCategoria as $c) { ?>
        <div>
          <div class="mb-1 flex justify-between text-sm"><span class="font-medium text-gray-700"><?= esc($c->nombre) ?></span><span class="text-gray-500"><?= number_format($c->total) ?></span></div>
          <div class="h-2.5 rounded-full bg-gray-100"><div class="h-2.5 rounded-full bg-brand-600" style="width: <?= (int) round($c->total / $maxCat * 100) ?>%"></div></div>
        </div>
        <?php } ?>
      </div>
      <?php } ?>
    </div>
  </div>

  <!-- Top cursos + actividad reciente + oficinas -->
  <div class="mt-6 grid grid-cols-1 gap-4 lg:grid-cols-3">
    <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-200">
      <h2 class="text-sm font-semibold text-gray-800"><?= lang('Dashboard.TopCourses') ?></h2>
      <?php if (empty($topCursos)) { ?>
      <p class="mt-6 text-center text-sm text-gray-400"><?= lang('Dashboard.NoData') ?></p>
      <?php } ?>
      <ol class="mt-4 space-y-3">
        <?php foreach ($topCursos as $i => $c) { ?>
        <li class="flex items-center gap-3">
          <span class="flex h-7 w-7 flex-shrink-0 items-center justify-center rounded-full bg-brand-50 text-xs font-semibold text-brand-700"><?= $i + 1 ?></span>
          <span class="min-w-0 flex-1 truncate text-sm text-gray-700" title="<?= esc($c->nombre) ?>"><?= esc($c->nombre) ?></span>
          <span class="text-sm font-semibold text-gray-800"><?= number_format($c->total) ?></span>
        </li>
        <?php } ?>
      </ol>
    </div>

    <div class="rounded-xl bg-white shadow-sm ring-1 ring-gray-200">
      <div class="flex items-center justify-between border-b border-gray-100 px-5 py-4">
        <h2 class="text-sm font-semibold text-gray-800"><?= lang('Dashboard.RecentActivity') ?></h2>
        <span class="inline-flex items-center gap-1 text-xs font-medium text-emerald-600">
          <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span> <?= lang('Dashboard.Live') ?>
        </span>
      </div>
      <div class="max-h-[340px] divide-y divide-gray-100 overflow-y-auto">
        <?php if (empty($ultimos)) { ?>
        <p class="px-5 py-6 text-center text-sm text-gray-400"><?= lang('Dashboard.NoCertificatesYet') ?></p>
        <?php } ?>
        <?php foreach ($ultimos as $u) { ?>
        <a href="/certificados/<?= (int) $u->idCertificado ?>/ver" target="_blank" class="flex items-start gap-3 px-5 py-3 hover:bg-gray-50">
          <span class="mt-0.5 inline-flex h-8 w-8 flex-shrink-0 items-center justify-center rounded-full bg-brand-50 text-brand-700">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
          </span>
          <div class="min-w-0 flex-1">
            <p class="text-sm text-gray-700"><?= lang('Dashboard.CertificateIssuedTo') ?> <span class="font-medium"><?= esc($u->nombre . ' ' . $u->apellido) ?></span></p>
            <p class="truncate text-xs text-gray-500"><?= esc($u->nombreCursoEmitido) ?> · <?= esc($u->oficina) ?></p>
          </div>
          <span class="flex-shrink-0 text-xs text-gray-400"><?= tiempoRelativo($u->created_at ?? $u->fechaEmision) ?></span>
        </a>
        <?php } ?>
      </div>
    </div>

    <?php if ($porOficina !== null) { ?>
    <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-200">
      <div class="flex items-center justify-between">
        <h2 class="text-sm font-semibold text-gray-800"><?= lang('Dashboard.TopOffices') ?></h2>
        <a href="/reportes" class="text-xs font-medium text-brand-600 hover:text-brand-800"><?= lang('Dashboard.ViewAll') ?> →</a>
      </div>
      <div class="mt-4 space-y-3">
        <?php $colores = ['bg-amber-400', 'bg-gray-300', 'bg-orange-400']; ?>
        <?php foreach (array_slice($porOficina, 0, 5) as $i => $o) { ?>
        <div class="flex items-center gap-3">
          <span class="flex h-7 w-7 flex-shrink-0 items-center justify-center rounded-full <?= $colores[$i] ?? 'bg-gray-100 !text-gray-500' ?> text-xs font-semibold text-white"><?= $i + 1 ?></span>
          <p class="min-w-0 flex-1 truncate text-sm font-medium text-gray-700"><?= esc($o->nombre . ' (' . $o->descripcion . ')') ?></p>
          <span class="flex-shrink-0 text-sm font-semibold text-gray-800"><?= number_format($o->total) ?></span>
        </div>
        <?php } ?>
      </div>
    </div>
    <?php } ?>
  </div>

  <!-- Acciones pendientes -->
  <?php if ($certificadosPorVencer > 0 || $isAdmin) { ?>
  <div class="mt-6 rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-200">
    <h2 class="text-sm font-semibold text-gray-800"><?= lang('Dashboard.PendingActions') ?></h2>
    <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
      <?php if ($certificadosPorVencer > 0) { ?>
      <div class="flex items-center justify-between rounded-lg bg-amber-50 p-4 ring-1 ring-amber-100">
        <div>
          <p class="text-2xl font-semibold text-amber-700"><?= number_format($certificadosPorVencer) ?></p>
          <p class="text-sm font-medium text-gray-700"><?= lang('Dashboard.CertificatesExpiring') ?></p>
          <p class="text-xs text-gray-500"><?= lang('Dashboard.Next30Days') ?></p>
        </div>
        <a href="/reportes/vencer" class="rounded-md bg-amber-500 px-3 py-1.5 text-xs font-semibold text-white hover:bg-amber-600"><?= lang('Dashboard.Review') ?></a>
      </div>
      <?php } ?>

      <?php if ($isAdmin && $oficinasSinPlantilla > 0) { ?>
      <div class="flex items-center justify-between rounded-lg bg-sky-50 p-4 ring-1 ring-sky-100">
        <div>
          <p class="text-2xl font-semibold text-sky-700"><?= number_format($oficinasSinPlantilla) ?></p>
          <p class="text-sm font-medium text-gray-700"><?= lang('Dashboard.OfficesWithoutTemplate') ?></p>
          <p class="text-xs text-gray-500"><?= lang('Dashboard.WontIssuePdfs') ?></p>
        </div>
        <a href="/plantillas" class="rounded-md bg-sky-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-sky-700"><?= lang('Dashboard.Configure') ?></a>
      </div>
      <?php } ?>

      <?php if ($isAdmin && $usuariosInactivos > 0) { ?>
      <div class="flex items-center justify-between rounded-lg bg-rose-50 p-4 ring-1 ring-rose-100">
        <div>
          <p class="text-2xl font-semibold text-rose-700"><?= number_format($usuariosInactivos) ?></p>
          <p class="text-sm font-medium text-gray-700"><?= lang('Dashboard.InactiveUsers') ?></p>
          <p class="text-xs text-gray-500"><?= lang('Dashboard.InactiveOrBlocked') ?></p>
        </div>
        <a href="/usuarios" class="rounded-md bg-rose-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-rose-700"><?= lang('Dashboard.Review') ?></a>
      </div>
      <?php } ?>
    </div>
  </div>
  <?php } ?>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
<script>
(function () {
  if (typeof Chart === 'undefined') { return; }
  var dias = <?= json_encode(array_keys($porDia)) ?>;
  var datos = <?= json_encode(array_values($porDia)) ?>;
  var hoy = <?= $diaHoy ?>;
  var ctx = document.getElementById('chartDiario');
  if (ctx) {
    new Chart(ctx, {
      type: 'line',
      data: { labels: dias, datasets: [{
        label: <?= json_encode(lang('Dashboard.Issued')) ?>,
        data: datos.map(function (v, i) { return i < hoy ? v : null; }),
        borderColor: '#2563eb', backgroundColor: 'rgba(37,99,235,.12)', fill: true,
        tension: .35, pointRadius: 2, borderWidth: 2
      }] },
      options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } },
        scales: { y: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: '#f1f5f9' } }, x: { grid: { display: false } } } }
    });
  }
  var est = document.getElementById('chartEstado');
  if (est) {
    new Chart(est, {
      type: 'doughnut',
      data: { labels: [<?= json_encode(lang('Dashboard.Issued')) ?>, <?= json_encode(lang('Dashboard.Cancelled')) ?>],
        datasets: [{ data: [<?= (int) $emitidos ?>, <?= (int) $cancelados ?>], backgroundColor: ['#2563eb', '#f43f5e'], borderWidth: 0 }] },
      options: { cutout: '72%', plugins: { legend: { display: false } } }
    });
  }
})();
</script>
