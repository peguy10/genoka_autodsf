@csrf

<div class="mb-3">
    <label for="declaration_id" class="form-label">Déclaration</label>
    <input type="number" name="declaration_id" class="form-control" id="declaration_id" value="{{ old('declaration_id', $auditAI->declaration_id ?? '') }}">
</div>

<div class="mb-3">
    <label for="risk_level" class="form-label">Niveau de risque</label>
    <select name="risk_level" class="form-control" id="risk_level">
        <option value="LOW" {{ (isset($auditAI) && $auditAI->risk_level === 'LOW') ? 'selected' : '' }}>LOW</option>
        <option value="MEDIUM" {{ (isset($auditAI) && $auditAI->risk_level === 'MEDIUM') ? 'selected' : '' }}>MEDIUM</option>
        <option value="HIGH" {{ (isset($auditAI) && $auditAI->risk_level === 'HIGH') ? 'selected' : '' }}>HIGH</option>
    </select>
</div>

<div class="mb-3">
    <label for="message" class="form-label">Message</label>
    <textarea name="message" class="form-control" id="message">{{ old('message', $auditAI->message ?? '') }}</textarea>
</div>

<button type="submit" class="btn btn-primary">Enregistrer</button>
