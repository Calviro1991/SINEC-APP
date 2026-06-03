<div class="row">

    <div class="col-md-6 mb-3">
        <label class="form-label">
            Nome
        </label>

        <input type="text" name="name" class="form-control" value="{{ old('name', $role->name ?? '') }}" required>
    </div>

    <div class="col-md-12 mb-3">

        <label class="form-label">
            Descrição
        </label>

        <textarea name="description" rows="4" class="form-control">{{ old('description', $role->description ?? '') }}</textarea>

    </div>

</div>
