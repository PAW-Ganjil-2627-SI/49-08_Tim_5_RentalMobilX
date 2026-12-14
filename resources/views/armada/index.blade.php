
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Armada - Rental Mobil</title>

    <!-- Menggunakan CSS dari project PHP lama -->
    <link rel="stylesheet" href="{{ asset('css/armada.css') }}">
</head>
<body>

    <div class="container">

        <h1>Data Armada</h1>

        @if(session('success'))
            <div class="alert-success">
                {{ session('success') }}
            </div>
        @endif

        <a href="{{ route('armada.create') }}" class="btn-tambah">
            + Tambah Armada
        </a>

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Plat Nomor</th>
                    <th>Merk</th>
                    <th>Tahun</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($armada as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->plat }}</td>
                        <td>{{ $item->merk }}</td>
                        <td>{{ $item->tahun }}</td>
                        <td>{{ $item->status }}</td>
                        <td>
                            <a href="{{ route('armada.edit', $item->id_armada) }}"
                               class="btn-edit">
                                Edit
                            </a>

                            <form action="{{ route('armada.destroy', $item->id_armada) }}"
                                  method="POST"
                                  style="display: inline;"
                                  onsubmit="return confirm('Yakin ingin menghapus data armada ini?')">

                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn-hapus">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">
                            Belum ada data armada.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

    </div>

</body>
</html>
