@extends('admin.app')
@section('content')

<form method="POST" action="{{ route('product_store') }}" enctype="multipart/form-data">
    @csrf
    <div class="container py-5">
        <div class="card shadow">
            <div class="card-body">
                <h3 class="text-center text-uppercase mb-4">Add Product</h3>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Category</label>
                        <select name="category_id" class="form-control">
                            @foreach (App\Models\Category::all() as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Product Name</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Price</label>
                        <input type="text" name="price" class="form-control" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Stock</label>
                        <input type="text" name="stock" class="form-control" required>
                    </div>

                    {{-- <div class="col-md-12 mb-3">
                        <label class="form-label">Upload Image</label>
                        <input type="file" name="image" class="form-control" required>
                    </div> --}}

                    <div class="col-md-12 mb-3">
                      <label class="form-label">Upload Image</label>
                      <input type="file" name="image" class="form-control" accept="image/*" onchange="previewThumbnail(event)" required>
                      <div class="mt-3">
                          <img id="thumbnail-preview" src="#" alt="Image Preview" class="img-thumbnail" style="display: none; max-height: 150px;">
                      </div>
                  </div>
                  
                </div>

                <div class="text-center pt-3">
                    <button type="submit" class="btn btn-warning px-5">Submit</button>
                </div>
            </div>
        </div>
    </div>
</form>

@endsection
<script>
  function previewThumbnail(event) {
      const input = event.target;
      const preview = document.getElementById('thumbnail-preview');

      if (input.files && input.files[0]) {
          const reader = new FileReader();

          reader.onload = function(e) {
              preview.src = e.target.result;
              preview.style.display = 'block';
          }

          reader.readAsDataURL(input.files[0]);
      }
  }
</script>
