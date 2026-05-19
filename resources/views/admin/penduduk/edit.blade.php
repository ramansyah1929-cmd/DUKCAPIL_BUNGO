<form action="{{ route('penduduk.update', $data->id) }}"
      method="POST">

    @csrf
    @method('PUT')

    <input type="text"
           name="jumlah_penduduk"
           value="{{ $data->jumlah_penduduk }}">

    <input type="text"
           name="laki_laki"
           value="{{ $data->laki_laki }}">

    <input type="text"
           name="perempuan"
           value="{{ $data->perempuan }}">

    <input type="text"
           name="sumber"
           value="{{ $data->sumber }}">

    <button type="submit">
        Update Data
    </button>

</form>