<h2><?= $obra ? "Editar Obra" : "Nueva Obra" ?></h2>

<form method="POST">

    <div class="mb-3">
        <label class="form-label">Nombre</label>
        <input
            type="text"
            name="nombre"
            class="form-control"
            value="<?= $obra["nombre"] ?? "" ?>"
            required
        >
    </div>

    <div class="mb-3">
        <label class="form-label">Ubicación</label>
        <input
            type="text"
            name="ubicacion"
            class="form-control"
            value="<?= $obra["ubicacion"] ?? "" ?>"
            placeholder="Ej: Comuna, dirección o referencia"
        >
    </div>

    <div class="row">
        <div class="col-md-6 mb-3">
            <label class="form-label">Fecha inicio</label>
            <input
                type="date"
                name="fecha_inicio"
                class="form-control"
                value="<?= $obra["fecha_inicio"] ?? "" ?>"
            >
        </div>

        <div class="col-md-6 mb-3">
            <label class="form-label">Fecha fin</label>
            <input
                type="date"
                name="fecha_fin"
                class="form-control"
                value="<?= $obra["fecha_fin"] ?? "" ?>"
            >
        </div>
    </div>

    <div class="mb-3">
        <label class="form-label">Estado</label>
        <select name="estado" class="form-control">
            <option value="En ejecución" <?= ($obra["estado"] ?? "") == "En ejecución" ? "selected" : "" ?>>
                En ejecución
            </option>
            <option value="Pausada" <?= ($obra["estado"] ?? "") == "Pausada" ? "selected" : "" ?>>
                Pausada
            </option>
            <option value="Finalizada" <?= ($obra["estado"] ?? "") == "Finalizada" ? "selected" : "" ?>>
                Finalizada
            </option>
        </select>
    </div>

    <button class="btn btn-primary">Guardar</button>
    <a href="index.php?r=obras" class="btn btn-secondary">Volver</a>

</form>
