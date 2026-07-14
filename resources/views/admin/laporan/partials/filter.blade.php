<form method="GET" action="{{ route($routeName) }}" class="report-filter">
  <div class="form-group-inline">
    <label>Bulan</label>
    <select name="bulan">
      @for($m = 1; $m <= 12; $m++)
        <option value="{{ $m }}" {{ (int)$bulan === $m ? 'selected' : '' }}>
          {{ \Carbon\Carbon::create()->month($m)->locale('id')->isoFormat('MMMM') }}
        </option>
      @endfor
    </select>
  </div>
  <div class="form-group-inline">
    <label>Tahun</label>
    <input type="number" name="tahun" value="{{ $tahun }}" min="2020" max="2100">
  </div>
  <button type="submit" class="btn-primary-admin"><i class="fa-solid fa-filter"></i> Tampilkan</button>
</form>
