<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<style>
  @page { size: A4 portrait; margin: 12mm 10mm; }
  * { box-sizing: border-box; }
  body { font-family: DejaVu Sans, sans-serif; color: #111; margin: 0; }
  .page { page-break-after: always; }
  .page:last-child { page-break-after: auto; }
  table.grid { width: 100%; border-collapse: separate; border-spacing: 6px; table-layout: fixed; }
  table.grid td { width: 50%; vertical-align: top; padding: 0; }
  .label {
    border: 0.7pt dashed #999;
    border-radius: 8px;
    padding: 10px 8px;
    text-align: center;
    min-height: 118mm;
  }
  .logo img { height: 44px; }
  .qr img { width: 62mm; height: 62mm; }
  .kode { font-size: 13pt; font-weight: bold; margin-top: 6px; word-break: break-all; }
  .nama { font-size: 11pt; margin-top: 4px; word-wrap: break-word; }
  .kode-aset { font-size: 9pt; color: #444; margin-top: 2px; font-family: DejaVu Sans Mono, monospace; }
</style>
</head>
<body>
  @forelse($items as $row)
    <div class="page">
      <table class="grid">
        @foreach($row->chunk(2) as $pair)
          <tr>
            @foreach($pair as $aset)
              <td>
                <div class="label">
                  @if(!empty($aset->logo_data_uri))
                    <div class="logo"><img src="{{ $aset->logo_data_uri }}" alt="Logo"></div>
                  @endif
                  <div class="qr"><img src="{{ $aset->qr_data_uri }}" alt="QR"></div>
                  <div class="kode">{{ $aset->nomor_label }}</div>
                  <div class="nama">{{ $aset->aset_nama }}</div>
                  <div class="kode-aset">{{ $aset->aset_kode }}</div>
                </div>
              </td>
            @endforeach
            @for($i = $pair->count(); $i < 2; $i++)
              <td></td>
            @endfor
          </tr>
        @endforeach
      </table>
    </div>
  @empty
    <p>Tidak ada data aset.</p>
  @endforelse
</body>
</html>
