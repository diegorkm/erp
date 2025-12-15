<h2><?= $obra ? "Editar Obra" : "Nueva Obra" ?></h2>

<form method="POST">

    <input type="text" name="nombre" class="form-control mb-2" placeholder="Nombre" value="<?= $obra["nombre"] ?? "" ?>" required>
    <input type="text" name="comuna" class="form-control mb-2" placeholder="Comuna" value="<?= $obra["comuna"] ?? "" ?>">
    <input type="text" name="direccion" class="form-control mb-2" placeholder="Dirección" value="<?= $obra["direccion"] ?? "" ?>">
    <input type="text" name="cliente" class="form-control mb-2" placeholder="Cliente" value="<?= $obra["cliente"] ?? "" ?>">


    <div class="row">
        <div class="col"><input type="date" name="fecha_inicio" class="form-control mb-2" value="<?= $obra["fecha_inicio"] ?? "" ?>"></div>
        <div class="col"><input type="date" name="fecha_fin" class="form-control mb-2" value="<?= $obra["fecha_fin"] ?? "" ?>"></div>
    </div>

    <select name="estado" class="form-control mb-2">
        <option value="En ejecución"  <?= ($obra["estado"] ?? "") == "En ejecución" ? "selected" : "" ?>>En ejecución</option>
        <option value="Pausada"       <?= ($obra["estado"] ?? "") == "Pausada" ? "selected" : "" ?>>Pausada</option>
        <option value="Finalizada"    <?= ($obra["estado"] ?? "") == "Finalizada" ? "selected" : "" ?>>Finalizada</option>
    </select>

    <button class="btn btn-primary">Guardar</button>
    <a href="index.php?r=obras" class="btn btn-secondary">Volver</a>

</form>
