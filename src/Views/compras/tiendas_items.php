<h2>Items de <?= $tienda['nombre'] ?></h2>

<form method="POST" action="index.php?r=compras/tiendas/items/add">
    <input type="hidden" name="tienda_id" value="<?= $tienda['id'] ?>">

    <div class="input-group mb-3">
        <input name="item" class="form-control" placeholder="Nuevo item..." required>
        <button class="btn btn-success">Añadir</button>
    </div>
</form>

<table class="table table-bordered">
    <tr>
        <th>Item</th>
        <th>Acción</th>
    </tr>

    <?php foreach ($items as $i): ?>
    <tr>
        <td><?= $i['item'] ?></td>
        <td>
            <a href="index.php?r=compras/tiendas/items/borrar&id=<?= $i['id'] ?>&tienda_id=<?= $tienda['id'] ?>"
               class="btn btn-sm btn-danger">Eliminar</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
