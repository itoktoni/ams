<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<style>
  @page { size: A4 portrait; margin: 10mm 8mm; }
  * { box-sizing: border-box; }
  body { font-family: DejaVu Sans, sans-serif; color: #111; margin: 0; }
  table.grid { width: 100%; border-collapse: separate; border-spacing: 3px; table-layout: fixed; }
  table.grid td { width: 25%; vertical-align: top; padding: 0; }
  table.grid tr { page-break-inside: avoid; }
  .label {
    border: 0.5pt dashed #999;
    border-radius: 4px;
    padding: 4px 3px;
    text-align: center;
    overflow: hidden;
  }
  table.top { width: 100%; border-collapse: collapse; table-layout: fixed; }
  table.top td { vertical-align: middle; padding: 0; }
  td.qr { width: 28mm; text-align: center; }
  .qr img { width: 26mm; height: 26mm; }
  td.data { text-align: left; padding-right: 2mm !important; overflow: hidden; }
  .kode { font-size: 6pt; font-weight: bold; margin-top: 2px; word-break: break-all; overflow-wrap: break-word; }
  .nama { font-size: 6.5pt; margin-top: 2px; word-break: break-word; overflow-wrap: break-word; }
  .logo img { height: 18px; margin-bottom: 1px; }
  .kode { font-size: 7pt; font-weight: bold; margin-top: 3px; word-break: break-all; }
  .nama { font-size: 7pt; margin-top: 2px; word-wrap: break-word; }
  .kode-aset { font-size: 6pt; color: #444; margin-top: 1px; font-family: DejaVu Sans Mono, monospace; }
</style>
</head>
<body>
  <table class="grid">
    @forelse($items as $row)
      <tr>
        @foreach($row as $aset)
          <td>
            <div class="label">
              <table class="top">
                <tr>
                  <td class="data">
                    @if(!empty($aset->logo_data_uri))
                      <div class="logo"><img src="{{ $aset->logo_data_uri }}" alt="Logo"></div>
                    @endif
                    <div class="kode">{!! str_replace('/', '/<wbr>', e($aset->nomor_label)) !!}</div>
                    <div class="nama">{{ \Illuminate\Support\Str::limit($aset->aset_nama, 40) }}</div>
                  </td>
                  <td class="qr"><div class="qr"><img src="{{ $aset->qr_data_uri }}" alt="QR"></div></td>
                </tr>
              </table>
            </div>
            </div>
          </td>
        @endforeach
        @for($i = $row->count(); $i < 4; $i++)
          <td></td>
        @endfor
      </tr>
    @empty
      <tr><td colspan="4">Tidak ada data aset.</td></tr>
    @endforelse
  </table>
</body>
</html>
