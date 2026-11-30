<!DOCTYPE html>
<html lang="<?= esc(service('language')->getLocale()) ?>" class="h-full">
<head>
  <meta charset="UTF-8">
  <title><?=$title?></title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="Cache-Control" content="no-cache, must-revalidate">
  <meta name="color-scheme" content="light only">
  <link rel="icon" href="<?=base_url();?>/favicon.png?v=<?=VERSION?>">
  <link href="<?=base_url();?>/css/tailwind.css?v=<?=VERSION?>" rel="stylesheet">
</head>
<body class="h-full bg-slate-100 text-gray-900">
<?php
$permisos = session()->get('permisos') ?? [];
$segActual = service('uri')->getSegment(1);
$itemsNav = [
    ['/dashboard', null, 'Translate.Home', 'op', '<svg class="h-5 w-5 flex-shrink-0 opacity-90" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l9-9 9 9M5 10v10a1 1 0 001 1h4v-6h4v6h4a1 1 0 001-1V10"/></svg>'],
    ['/certificados', 'certificados.ver', 'Translate.CreateCertificates', 'op', '<svg class="h-5 w-5 flex-shrink-0 opacity-90" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>'],
    ['/students', 'estudiantes.ver', 'Translate.Students', 'op', '<svg class="h-5 w-5 flex-shrink-0 opacity-90" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 013-3.87m5-5.13a4 4 0 100-8 4 4 0 000 8zm6 3a4 4 0 100-8 4 4 0 000 8z"/></svg>'],
    ['/certificates', 'certificados.ver_listado', 'Translate.Certificates', 'op', '<svg class="h-5 w-5 flex-shrink-0 opacity-90" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z"/></svg>'],
    ['/reportes', 'reportes.ver_emitidos', 'Translate.Reports', 'op', '<svg class="h-5 w-5 flex-shrink-0 opacity-90" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M3 3v18h18M7 15l4-6 4 3 4-7"/></svg>'],
    ['/cursos', 'cursos.ver', 'Translate.Courses', 'adm', '<svg class="h-5 w-5 flex-shrink-0 opacity-90" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25"/></svg>'],
    ['/plantillas', 'plantillas.ver', 'Translate.Templates', 'adm', '<svg class="h-5 w-5 flex-shrink-0 opacity-90" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 17.25v1.007a3 3 0 01-.879 2.122L7.5 21h9l-.621-.621A3 3 0 0115 18.257V17.25m6-12V15a2.25 2.25 0 01-2.25 2.25H5.25A2.25 2.25 0 013 15V5.25m18 0A2.25 2.25 0 0018.75 3H5.25A2.25 2.25 0 003 5.25m18 0V12a2.25 2.25 0 01-2.25 2.25H5.25A2.25 2.25 0 013 12V5.25"/></svg>'],
    ['/usuarios', 'usuarios.ver', 'Translate.Users', 'adm', '<svg class="h-5 w-5 flex-shrink-0 opacity-90" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z"/></svg>'],
    ['/roles', 'roles.ver', 'Translate.Roles', 'adm', '<svg class="h-5 w-5 flex-shrink-0 opacity-90" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z"/></svg>'],
];
$gruposNav = ['op' => 'Translate.SectionOperation', 'adm' => 'Translate.SectionAdmin'];
?>
<div class="flex h-screen overflow-hidden">

  <!-- Sidebar (desktop) -->
  <aside class="hidden md:flex md:w-64 md:flex-shrink-0 md:flex-col bg-brand-900">
    <div class="flex items-center gap-3 px-4 py-4 border-b border-white/10">
      <img src="<?=base_url();?>/img/logo.png" class="h-10 w-10 object-contain" alt="RUCMA">
      <div>
        <p class="text-white font-semibold leading-tight">RUCMA</p>
        <p class="text-brand-300 text-xs"><?= lang('Translate.Tagline') ?></p>
      </div>
    </div>
    <nav class="flex-1 space-y-1 overflow-y-auto px-3 py-2">
    <?php foreach ($gruposNav as $g => $tituloKey) {
        $visibles = array_filter($itemsNav, fn ($it) => $it[3] === $g && ($it[1] === null || in_array($it[1], $permisos, true)));
        if (!$visibles) continue; ?>
      <p class="px-3 pb-1 pt-4 text-[11px] font-semibold uppercase tracking-wider text-brand-300/70"><?= lang($tituloKey) ?></p>
      <?php foreach ($visibles as $it) { $activo = $segActual === trim($it[0], '/'); ?>
      <a href="<?= $it[0] ?>" class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium <?= $activo ? 'bg-blue-600 text-white shadow-sm' : 'text-brand-100 hover:bg-white/10 hover:text-white' ?>">
        <?= $it[4] ?>
        <?= lang($it[2]) ?>
      </a>
      <?php } ?>
    <?php } ?>
    </nav>
    <div class="px-3 py-3 border-t border-white/10">
      <a href="/logout" class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium text-brand-100 hover:bg-white/10 hover:text-white">
        <svg class="h-5 w-5 flex-shrink-0 text-orange-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 5v1a3 3 0 01-3 3H6a3 3 0 01-3-3V6a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
        <?php echo lang('Translate.Logout'); ?>
      </a>
      <p class="px-3 pt-2 text-[11px] text-brand-300/60">RUCMA v<?=VERSION?></p>
    </div>
  </aside>

  <!-- Sidebar (mobile) -->
  <div id="mobileSidebar" class="fixed inset-0 z-40 hidden md:hidden">
    <div class="absolute inset-0 bg-black/50" onclick="toggleSidebar(false)"></div>
    <div class="relative flex h-full w-64 flex-col bg-brand-900">
      <div class="flex items-center gap-3 px-4 py-4 border-b border-white/10">
        <img src="<?=base_url();?>/img/logo.png" class="h-10 w-10 object-contain" alt="RUCMA">
        <p class="text-white font-semibold">RUCMA</p>
      </div>
      <nav class="flex-1 space-y-1 overflow-y-auto px-3 py-2">
      <?php foreach ($gruposNav as $g => $tituloKey) {
        $visibles = array_filter($itemsNav, fn ($it) => $it[3] === $g && ($it[1] === null || in_array($it[1], $permisos, true)));
        if (!$visibles) continue; ?>
      <p class="px-3 pb-1 pt-4 text-[11px] font-semibold uppercase tracking-wider text-brand-300/70"><?= lang($tituloKey) ?></p>
      <?php foreach ($visibles as $it) { $activo = $segActual === trim($it[0], '/'); ?>
      <a href="<?= $it[0] ?>" class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium <?= $activo ? 'bg-blue-600 text-white shadow-sm' : 'text-brand-100 hover:bg-white/10 hover:text-white' ?>">
        <?= $it[4] ?>
        <?= lang($it[2]) ?>
      </a>
      <?php } ?>
    <?php } ?>
        <a href="/logout" class="mt-4 flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium text-brand-100 hover:bg-white/10 hover:text-white"><?php echo lang('Translate.Logout'); ?></a>
      </nav>
    </div>
  </div>

  <div class="flex flex-1 flex-col overflow-hidden">
    <header class="flex items-center gap-3 bg-brand-900 px-4 py-2.5 text-white md:px-6">
      <button type="button" class="md:hidden text-white/80" onclick="toggleSidebar(true)">
        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5M3.75 17.25h16.5"/></svg>
      </button>
      <?php if (in_array('certificados.ver_listado', $permisos, true)) { ?>
      <form action="/certificates" method="get" class="hidden max-w-md flex-1 sm:block">
        <div class="relative">
          <input type="text" name="busqueda" placeholder="<?= esc(lang('Translate.SearchPlaceholder')) ?>"
                 class="w-full rounded-full border-0 bg-white py-2 pl-4 pr-10 text-sm text-gray-700 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-400">
          <svg class="pointer-events-none absolute right-3 top-2.5 h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.2-5.2m2.2-5.3a7.5 7.5 0 11-15 0 7.5 7.5 0 0115 0z"/></svg>
        </div>
      </form>
      <?php } ?>
      <div class="ml-auto flex items-center gap-3">
        <?php $idiomaActual = service('language')->getLocale(); ?>
        <span class="hidden items-center gap-2 rounded-md bg-white px-3 py-1.5 text-sm text-gray-700 lg:inline-flex">
          <svg class="h-4 w-4 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6l4 2m6-2a10 10 0 11-20 0 10 10 0 0120 0z"/></svg>
          <?= date('d/m/Y') ?>
        </span>
        <span class="hidden items-center gap-1.5 text-xs text-emerald-300 lg:inline-flex"><span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span><?= lang('Dashboard.Live') ?></span>
        <div class="flex overflow-hidden rounded-md border border-white/20 text-xs font-medium">
          <a href="/idioma/en" class="px-2 py-1 <?= $idiomaActual === 'en' ? 'bg-white text-brand-900' : 'text-white/80 hover:bg-white/10' ?>">EN</a>
          <a href="/idioma/es" class="px-2 py-1 <?= $idiomaActual === 'es' ? 'bg-white text-brand-900' : 'text-white/80 hover:bg-white/10' ?>">ES</a>
        </div>
        <?php if (session()->get('isAdmin')) { ?>
        <select onchange="window.location='/oficina-vista/' + this.value;"
                class="max-w-[10rem] rounded-md border-0 bg-white px-2 py-1.5 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-400">
          <option value="0" <?= session()->get('oficinaVista') === null ? 'selected' : '' ?>><?php echo lang('Translate.AllOffices'); ?></option>
          <?php foreach (session()->get('oficinasDisponibles') ?? [] as $o) { ?>
          <option value="<?= (int) $o->idOficina ?>" <?= (int) session()->get('oficinaVista') === (int) $o->idOficina ? 'selected' : '' ?>>
            <?= esc($o->nombre . ' (' . $o->descripcion . ')') ?>
          </option>
          <?php } ?>
        </select>
        <?php } ?>
        <div class="flex items-center gap-2 border-l border-white/15 pl-3">
          <span class="flex h-9 w-9 items-center justify-center rounded-full bg-amber-500 text-sm font-semibold text-white"><?= esc(mb_strtoupper(mb_substr((string) ($nombre ?? '?'), 0, 1))) ?></span>
          <div class="hidden leading-tight sm:block">
            <p class="text-sm font-semibold"><?= esc($nombre ?? '') ?></p>
            <p class="text-xs text-amber-300"><?= esc(implode(', ', session()->get('roles') ?? [])) ?></p>
          </div>
        </div>
      </div>
    </header>

    <main class="flex-1 overflow-y-auto">
