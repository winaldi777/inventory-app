<h1>Tambah Barang</h1>

<form action="/items" method="POST">
  @csrf <label>Nama Barang:</label><br>
  <input type="text" name="name"><br><br>

  <label>Kategori:</label><br>
  <select name="category_id">
    @foreach($categories as $category)
      <option value="{{ $category->id }}">{{ $category->name }}</option>
    @endforeach
  </select><br><br>

  <label>Stok:</label><br>
  <input type="number" name="stock"><br><br>

  <label>Harga:</label><br>
  <input type="number" name="price"><br><br>

  <button type="submit">Simpan Barang</button>
</form>