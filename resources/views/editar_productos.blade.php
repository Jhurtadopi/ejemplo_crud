<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Productos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
  <body>
    <div class="container text-center">
        <form action="{{ route('productos.update',$product->id) }}" method="post">
            @method('PUT')
            @csrf
            <div class="mb-3">
                <label for="nom" class="form-label">Nombre:
                    <input value="{{ $product->name }}" type="text" id="nom" name="nombre" class="form-control" require>
                </label> 
            </div>
            <div class="mb-3">
                <label for="descri" class="form-label">Descripcion:
                    <input value="{{ $product->description }}" type="text" id="descripcion" name="descri" class="form-control" require>  
                </label>
            </div>
            <div class="mb-3">
                <label for="precio" class="form-label">Precio:
                    <input value="{{ $product->price }}" type="number" id="precio" name="precio" step="any" class="form-control" require>
                </label>
            </div>
            <input type="submit" class="btn btn-success btn-block" name="save" value="editar">
        </form>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>