<div class="row">

    <div class="col-md-6 mb-3">

        <label class="form-label">
            Permission
        </label>

        <input type="text" name="name" class="form-control" value="{{ old('name', $permission->name ?? '') }}"
            required>

    </div>

    <div class="col-md-12 mb-3">

        <label class="form-label">
            Descrição
        </label>

        <textarea name="description" rows="4" class="form-control">{{ old('description', $permission->description ?? '') }}</textarea>

    </div>

</div>
