<h1>Daftar Inventaris Barang</h1>

<table border='1'>
  <tr>
    <th>Nama Barang</th>
    <th>Kategori</th>
    <th>Stok</th>
    <th>Harga</th>
  </tr>
  @foreach ($items as $item)
  <tr>
    <td>{{ $item->name }}</td>
    <td>{{ $item->category->name }}</td>
    <td>{{ $item->stock }}</td>
    <td>Rp {{ number_format($item->price, 0, ',', '.') }}</td>
  </tr>
  @endforeach
</table>