<h2>Editar Tienda</h2>

<form method="POST">
    <div class="mb-3">
        <label>Nombre</label>
        <input name="nombre" class="form-control" value="<?= $tienda['nombre'] ?>" required>
    </div>

    <button class="btn btn-primary">Actualizar</button>
</form>
