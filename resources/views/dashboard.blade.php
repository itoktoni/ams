<x-layouts::app title="Dashboard">
@php
  $user = auth()->user();
  $greet = now()->hour < 12 ? 'Selamat pagi' : (now()->hour < 15 ? 'Selamat siang' : (now()->hour < 18 ? 'Selamat sore' : 'Selamat malam'));
  $pctAktif = $amsStats['total_aset'] ? round($amsStats['aset_aktif']/$amsStats['total_aset']*100) : 0;
  $totalNilaiFmt = number_format($amsStats['total_nilai'] ?? 0, 0, ',', '.');
  $roleLabel = ['developer'=>'Developer','admin'=>'Admin','supervisor'=>'Supervisor','teknisi'=>'Teknisi','pengguna_aset'=>'Pengguna Aset','user'=>'User','customer'=>'Customer'][$role] ?? ucfirst($role);
@endphp

<style>
  .kpi-card{transition:transform .15s, box-shadow .15s}
  @media(min-width:768px){.kpi-card:hover{transform:translateY(-2px);box-shadow:0 8px 24px rgba(0,40,142,.08)}}
  .chart-wrap{position:relative; width:100%; min-width:0; overflow:hidden}
  .chart-wrap .apexcharts-canvas{width:100% !important; margin:0 auto !important}
</style>

<div class="w-full min-w-0 overflow-hidden">

  {{-- HEADER --}}
  <div class="flex flex-col gap-3 sm:gap-4 mb-4 sm:mb-6 min-w-0">
    <div class="min-w-0">
      <p class="text-[10px] sm:text-xs font-bold tracking-[0.14em] text-primary uppercase mb-1 truncate">AMS • Asset Management System • {{ $roleLabel }}</p>
      <h1 class="text-xl sm:text-2xl lg:text-[28px] font-bold tracking-tight text-on-surface leading-tight break-words">{{$greet}}, {{ strtok($user->name ?? 'Admin', ' ') }} 👋</h1>
      <p class="text-xs sm:text-sm text-on-surface-variant mt-1.5 leading-relaxed break-words">{{ now()->translatedFormat('l, d F Y') }}
        @if($role==='customer') • Lelang publik
        @else • {{ $amsStats['total_aset'] }} aset • {{ $amsStats['bbm_menunggu'] }} pengajuan BBM menunggu
        @endif
      </p>
    </div>
    <div class="flex flex-col sm:flex-row gap-2 sm:items-center min-w-0">
      @if($role==='customer')
        <a href="{{ route('lelang.index') }}" class="inline-flex items-center justify-center gap-2 bg-primary text-on-primary px-4 py-2.5 rounded-xl text-sm font-semibold hover:bg-[#001d6b] transition w-full sm:w-auto shrink-0">
          <span class="material-symbols-outlined text-[18px]">gavel</span> Lihat Lelang
        </a>
      @else
        <a href="{{ route('aset.getCreate') }}" class="inline-flex items-center justify-center gap-2 bg-primary text-on-primary px-4 py-2.5 rounded-xl text-sm font-semibold hover:bg-[#001d6b] transition w-full sm:w-auto shrink-0">
          <span class="material-symbols-outlined text-[18px]">add</span> Tambah Aset
        </a>
        <a href="{{ route('bbm-pengajuan.getCreate') }}" class="inline-flex items-center justify-center gap-2 bg-white border border-outline-variant text-on-surface px-4 py-2.5 rounded-xl text-sm font-semibold hover:bg-surface-container transition w-full sm:w-auto shrink-0">
          <span class="material-symbols-outlined text-[18px]">local_gas_station</span> Ajukan BBM
        </a>
      @endif
    </div>
  </div>

  @if($role==='customer')
  <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 sm:gap-4 mb-3 sm:mb-4 min-w-0">
    <a href="{{ route('lelang.index') }}" class="kpi-card bg-white border border-outline-variant rounded-2xl p-4 sm:p-5 min-w-0 hover:shadow-sm transition">
      <p class="text-[10px] font-bold tracking-widest text-on-surface-variant uppercase">Lelang Publik</p>
      <p class="text-2xl font-bold text-primary mt-1">Penjualan Aset</p>
      <p class="text-xs text-on-surface-variant mt-2">Lihat aset lelang & ajukan penawaran</p>
    </a>
    <div class="kpi-card bg-white border border-outline-variant rounded-2xl p-4 sm:p-5 min-w-0">
      <p class="text-[10px] font-bold tracking-widest text-on-surface-variant uppercase">Akun</p>
      <p class="text-lg font-bold text-on-surface mt-1">{{ $user->name }}</p>
      <p class="text-xs text-on-surface-variant">Customer • lelang only</p>
    </div>
    <div class="kpi-card bg-primary text-on-primary rounded-2xl p-4 sm:p-5 min-w-0">
      <p class="text-[10px] font-bold tracking-widest uppercase opacity-80">Akses</p>
      <p class="text-sm font-semibold mt-1">Menu admin disembunyikan — hubungi admin untuk akses lain</p>
    </div>
  </div>
  @else
  @php
    $pctMaint = $amsStats['total_aset'] ? round($amsStats['aset_maintenance']/$amsStats['total_aset']*100) : 0;
    $pctRusak = $amsStats['total_aset'] ? round($amsStats['aset_rusak']/$amsStats['total_aset']*100) : 0;
  @endphp

  {{-- 4 angka utama: Aset + BBM --}}
  <div class="grid grid-cols-2 xl:grid-cols-4 gap-3 sm:gap-4 mb-4 sm:mb-5 min-w-0">

    <div class="kpi-card bg-white border border-outline-variant rounded-2xl p-3 sm:p-4 min-w-0 flex flex-col">
      <div class="flex items-center gap-2 mb-2 min-w-0">
        <span class="material-symbols-outlined text-primary text-[18px] shrink-0">precision_manufacturing</span>
        <span class="text-[10px] font-bold tracking-widest text-on-surface-variant uppercase truncate">Total Aset</span>
      </div>
      <p class="text-xl sm:text-2xl font-bold text-on-surface truncate">{{ number_format($amsStats['total_aset']) }}</p>
      <p class="text-[11px] text-on-surface-variant mt-1 truncate"><span class="text-success font-semibold">{{ $amsStats['aset_aktif'] }} aktif</span> • {{ $amsStats['aset_maintenance'] }} maint • {{ $amsStats['aset_rusak'] }} rusak</p>
      <div class="mt-auto pt-2.5">
        <div class="h-1.5 bg-surface-container rounded-full overflow-hidden flex">
          <div class="bg-success h-full" style="width:{{ $pctAktif }}%"></div>
          <div class="bg-warning h-full" style="width:{{ $pctMaint }}%"></div>
          <div class="bg-error h-full" style="width:{{ $pctRusak }}%"></div>
        </div>
      </div>
    </div>

    <div class="kpi-card bg-white border border-outline-variant rounded-2xl p-3 sm:p-4 min-w-0 flex flex-col">
      <div class="flex items-center gap-2 mb-2 min-w-0">
        <span class="material-symbols-outlined text-[#0ea5e9] text-[18px] shrink-0">account_balance_wallet</span>
        <span class="text-[10px] font-bold tracking-widest text-on-surface-variant uppercase truncate">Nilai Perolehan</span>
      </div>
      <p class="text-base sm:text-lg lg:text-xl font-bold text-on-surface truncate leading-tight">{{ formatRupiah($amsStats['total_nilai'] ?? 0) }}</p>
      <p class="text-[11px] text-on-surface-variant mt-1 truncate">{{ number_format($amsStats['total_aset']) }} aset tercatat</p>
      <div class="mt-auto pt-2.5">
        <a href="{{ route('buku-penyusutan.getTable') }}" class="text-[11px] font-semibold text-primary hover:underline inline-flex items-center gap-1">Buku penyusutan <span class="material-symbols-outlined text-[14px]">arrow_forward</span></a>
      </div>
    </div>

    <div class="kpi-card bg-white border border-outline-variant rounded-2xl p-3 sm:p-4 min-w-0 flex flex-col">
      <div class="flex items-center gap-2 mb-2 min-w-0">
        <span class="material-symbols-outlined text-warning text-[18px] shrink-0">local_gas_station</span>
        <span class="text-[10px] font-bold tracking-widest text-on-surface-variant uppercase truncate">BBM Bulan Ini</span>
      </div>
      <p class="text-xl sm:text-2xl font-bold text-on-surface truncate">{{ number_format($amsStats['bbm_bulan_count']) }} <span class="text-xs font-medium text-on-surface-variant">pengajuan</span></p>
      <p class="text-[11px] mt-1 truncate {{ $amsStats['bbm_menunggu'] > 0 ? 'text-warning font-semibold' : 'text-on-surface-variant' }}">{{ $amsStats['bbm_menunggu'] }} menunggu • {{ formatQty($amsStats['bbm_liter_bulan']) }} L disetujui</p>
      <div class="mt-auto pt-2.5">
        <a href="{{ route('bbm-pengajuan.getTable') }}" class="text-[11px] font-semibold text-primary hover:underline inline-flex items-center gap-1">Kelola pengajuan <span class="material-symbols-outlined text-[14px]">arrow_forward</span></a>
      </div>
    </div>

    <div class="kpi-card bg-white border border-outline-variant rounded-2xl p-3 sm:p-4 min-w-0 flex flex-col">
      <div class="flex items-center gap-2 mb-2 min-w-0">
        <span class="material-symbols-outlined text-error text-[18px] shrink-0">description</span>
        <span class="text-[10px] font-bold tracking-widest text-on-surface-variant uppercase truncate">Dokumen Expired</span>
      </div>
      <p class="text-xl sm:text-2xl font-bold {{ $amsStats['dokumen_expired_soon'] > 0 ? 'text-error' : 'text-on-surface' }} truncate">{{ number_format($amsStats['dokumen_expired_soon']) }}</p>
      <p class="text-[11px] text-on-surface-variant mt-1 truncate">expired &lt; 30 hari</p>
      <div class="mt-auto pt-2.5">
        <a href="{{ route('dokumen-aset.getTable') }}" class="text-[11px] font-semibold text-primary hover:underline inline-flex items-center gap-1">Lihat dokumen <span class="material-symbols-outlined text-[14px]">arrow_forward</span></a>
      </div>
    </div>
  </div>
  @endif

  {{-- MAIN: charts — admin only --}}
  @if(in_array($role,['developer','admin','supervisor']))
  <div class="grid grid-cols-1 lg:grid-cols-2 gap-3 sm:gap-4 mb-4 sm:mb-5 min-w-0">
    <div class="bg-white border border-outline-variant rounded-2xl p-3 sm:p-5 min-w-0 overflow-hidden">
      <h3 class="font-semibold text-sm sm:text-base text-on-surface flex items-center gap-2 mb-3 truncate"><span class="w-7 h-7 sm:w-8 sm:h-8 rounded-lg bg-success/10 flex items-center justify-center shrink-0"><span class="material-symbols-outlined text-success text-[16px] sm:text-[18px]">donut_large</span></span> Status Aset</h3>
      <div class="bg-surface-container rounded-xl p-2 sm:p-3 chart-wrap">
        @if($amsChartAset){!! $amsChartAset->container() !!}@else<p class="text-sm text-center py-8 text-on-surface-variant">Belum ada data</p>@endif
      </div>
      <div class="flex flex-wrap gap-1.5 mt-3">
        @foreach(($kategoriDist ?? []) as $k)
          <span class="text-[10px] sm:text-[11px] font-semibold bg-surface-container px-2 py-1 rounded-full truncate max-w-full">{{ $k['nama'] }} • {{ $k['total'] }}</span>
        @endforeach
      </div>
    </div>

    <div class="bg-white border border-outline-variant rounded-2xl p-3 sm:p-5 min-w-0 overflow-hidden">
      <h3 class="font-semibold text-sm sm:text-base text-on-surface flex items-center gap-2 mb-3 truncate"><span class="w-7 h-7 sm:w-8 sm:h-8 rounded-lg bg-primary/10 flex items-center justify-center shrink-0"><span class="material-symbols-outlined text-primary text-[16px] sm:text-[18px]">bar_chart</span></span> BBM Disetujui</h3>
      <div class="bg-surface-container rounded-xl p-2 sm:p-3 chart-wrap">
        @if($amsChartBbm){!! $amsChartBbm->container() !!}@else<p class="text-sm text-center py-8 text-on-surface-variant">Belum ada data</p>@endif
      </div>
    </div>
  </div>

  {{-- BOTTOM: Aset terbaru + Pengajuan BBM terbaru --}}
  <div class="grid grid-cols-1 xl:grid-cols-2 gap-3 sm:gap-4 mb-4 sm:mb-6 min-w-0">
    <div class="bg-white border border-outline-variant rounded-2xl p-3 sm:p-5 min-w-0 overflow-hidden">
      <div class="flex items-center justify-between gap-2 mb-3 sm:mb-4 min-w-0">
        <h3 class="font-semibold text-sm sm:text-base flex items-center gap-2 min-w-0"><span class="w-7 h-7 sm:w-8 sm:h-8 rounded-lg bg-primary/10 flex items-center justify-center shrink-0"><span class="material-symbols-outlined text-primary text-[16px] sm:text-[18px]">inventory_2</span></span><span class="truncate">Aset Terbaru</span></h3>
        <a href="{{ route('aset.getTable') }}" class="text-xs font-semibold text-primary hover:underline shrink-0">Lihat semua</a>
      </div>
      @if(!empty($recentAset))
      <div class="space-y-2">
        @foreach($recentAset as $a)
          <a href="{{ route('aset.getUpdate', ['id'=>$a['id']]) }}" class="flex items-center gap-2 sm:gap-3 p-2.5 sm:p-3 rounded-xl hover:bg-surface-container transition border border-transparent hover:border-outline-variant min-w-0 overflow-hidden">
            <span class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-surface-container flex items-center justify-center shrink-0 overflow-hidden">
              @if($a['foto']) <img src="{{ fileUrl($a['foto']) }}" class="w-full h-full object-cover" alt=""> @else <span class="material-symbols-outlined text-on-surface-variant text-[18px]">image</span> @endif
            </span>
            <span class="min-w-0 flex-1">
              <span class="text-xs sm:text-sm font-semibold truncate block">{{ $a['nama'] }}</span>
              <span class="text-[11px] sm:text-xs text-on-surface-variant truncate block">{{ $a['kode'] }} • {{ $a['kategori'] }}</span>
            </span>
            <span class="text-[10px] sm:text-[11px] font-bold px-2 py-1 rounded-full whitespace-nowrap shrink-0 {{ $a['status']==='aktif'?'bg-success/10 text-success':($a['status']==='maintenance'?'bg-warning/10 text-warning':'bg-error/10 text-error') }}">{{ strtoupper($a['status']) }}</span>
          </a>
        @endforeach
      </div>
      @else
        <p class="text-sm text-on-surface-variant text-center py-8">Belum ada aset</p>
      @endif
    </div>

    <div class="bg-white border border-outline-variant rounded-2xl p-3 sm:p-5 min-w-0 overflow-hidden">
      <div class="flex items-center justify-between gap-2 mb-3 sm:mb-4 min-w-0">
        <h3 class="font-semibold text-sm sm:text-base flex items-center gap-2 min-w-0"><span class="w-7 h-7 sm:w-8 sm:h-8 rounded-lg bg-warning/10 flex items-center justify-center shrink-0"><span class="material-symbols-outlined text-warning text-[16px] sm:text-[18px]">local_gas_station</span></span><span class="truncate">Pengajuan BBM Terbaru</span></h3>
        <a href="{{ route('bbm-pengajuan.getTable') }}" class="text-xs font-semibold text-primary hover:underline shrink-0">Lihat semua</a>
      </div>
      @if(!empty($recentBbm))
      <div class="space-y-2">
        @foreach($recentBbm as $b)
          <a href="{{ route('bbm-pengajuan.getUpdate', ['id'=>$b['id']]) }}" class="flex items-center gap-2 sm:gap-3 p-2.5 sm:p-3 rounded-xl hover:bg-surface-container transition border border-transparent hover:border-outline-variant min-w-0 overflow-hidden">
            <span class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl flex items-center justify-center shrink-0 {{ $b['status']==='menunggu'?'bg-warning/10 text-warning':($b['status']==='disetujui'?'bg-success/10 text-success':'bg-error/10 text-error') }}">
              <span class="material-symbols-outlined text-[18px] sm:text-[20px]">local_gas_station</span>
            </span>
            <span class="min-w-0 flex-1">
              <span class="text-xs sm:text-sm font-semibold truncate block">{{ $b['nomor'] }} • {{ formatQty($b['liter']) }} L</span>
              <span class="text-[11px] sm:text-xs text-on-surface-variant truncate block">{{ $b['user'] }} • {{ $b['periode'] }}</span>
            </span>
            <span class="text-[10px] sm:text-[11px] font-bold px-2 py-1 rounded-full whitespace-nowrap shrink-0 {{ $b['status']==='menunggu'?'bg-warning text-white':($b['status']==='disetujui'?'bg-success text-white':'bg-error text-white') }}">{{ strtoupper($b['status']) }}</span>
          </a>
        @endforeach
      </div>
      @else
        <p class="text-sm text-on-surface-variant text-center py-8">Belum ada pengajuan</p>
      @endif
    </div>
  </div>
  @endif

  {{-- Quick nav --}}
  @if($role==='customer')
  <div class="bg-white border border-outline-variant rounded-2xl p-3 sm:p-5 min-w-0 overflow-hidden">
    <h3 class="font-semibold text-sm sm:text-base mb-3 truncate">Akses Cepat</h3>
    <div class="grid grid-cols-1 gap-2 min-w-0">
      <a href="{{ route('lelang.index') }}" class="flex items-center gap-3 p-3 rounded-xl bg-surface-container hover:bg-surface-container-high transition">
        <span class="w-10 h-10 rounded-xl bg-white border border-outline-variant flex items-center justify-center shrink-0"><span class="material-symbols-outlined text-primary">gavel</span></span>
        <span class="text-sm font-semibold">Lelang Publik</span>
      </a>
    </div>
  </div>
  @elseif(!in_array($role,['developer','admin','supervisor']))
  <div class="bg-white border border-outline-variant rounded-2xl p-3 sm:p-5 min-w-0 overflow-hidden">
    <h3 class="font-semibold text-sm sm:text-base mb-3 truncate">Akses Cepat</h3>
    <div class="grid grid-cols-2 sm:grid-cols-3 gap-2 min-w-0">
      @php $q2=[['aset','Aset Saya','precision_manufacturing'],['bbm-pengajuan','BBM Saya','local_gas_station'],['bbm-kuota','Kuota BBM','gas_meter']]; @endphp
      @foreach($q2 as [$r,$l,$ic])
        <a href="{{ route($r.'.getTable') }}" class="flex flex-col items-center gap-2 p-3 sm:p-4 rounded-xl bg-surface-container hover:bg-surface-container-high transition border border-transparent hover:border-outline-variant">
          <span class="w-10 h-10 rounded-xl bg-white border border-outline-variant flex items-center justify-center shrink-0"><span class="material-symbols-outlined text-primary text-[20px]">{{ $ic }}</span></span>
          <span class="text-xs font-semibold text-center">{{ $l }}</span>
        </a>
      @endforeach
    </div>
  </div>
  @else
  <div class="bg-white border border-outline-variant rounded-2xl p-3 sm:p-5 min-w-0 overflow-hidden">
    <h3 class="font-semibold text-sm sm:text-base mb-3 truncate">Akses Cepat</h3>
    <div class="grid grid-cols-3 sm:grid-cols-4 gap-2 min-w-0">
      @php $q=[['aset','Aset','precision_manufacturing'],['bbm-pengajuan','Pengajuan BBM','local_gas_station'],['bbm-kuota','Kuota BBM','gas_meter'],['dokumen-aset','Dokumen','folder']]; @endphp
      @foreach($q as [$r,$l,$ic])
        <a href="{{ route($r.'.getTable') }}" class="flex flex-col items-center gap-1.5 sm:gap-2 p-2.5 sm:p-4 rounded-xl bg-surface-container hover:bg-surface-container-high transition border border-transparent hover:border-outline-variant min-w-0 overflow-hidden">
          <span class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-white border border-outline-variant flex items-center justify-center shrink-0"><span class="material-symbols-outlined text-primary text-[18px] sm:text-[20px]">{{ $ic }}</span></span>
          <span class="text-[11px] sm:text-xs font-semibold truncate w-full text-center">{{ $l }}</span>
        </a>
      @endforeach
    </div>
  </div>
  @endif

</div>

@push('scripts')
  @if($amsChartAset) {!! $amsChartAset->script() !!} @endif
  @if($amsChartBbm) {!! $amsChartBbm->script() !!} @endif
  <script>
    window.addEventListener('load', () => {
      setTimeout(() => window.dispatchEvent(new Event('resize')), 300);
    });
  </script>
@endpush
</x-layouts::app>
