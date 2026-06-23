import { useEffect, useState } from 'react';

function humanTemplateName(name) {
  return name.replace(/\s+Block$/i, '');
}

function pad(num) {
  return String(num).padStart(2, '0');
}

export default function BlockFieldEditor({
  block,
  index,
  isOpen,
  onToggle,
  onSave,
  onRemove,
  dragHandlers,
  isDragging,
  isDragOver,
}) {
  const [values, setValues] = useState({});
  const [saving, setSaving] = useState(false);
  const [error, setError] = useState(null);

  useEffect(() => {
    const initial = {};
    block.fields.forEach((field) => {
      initial[field.id] = field.value ?? '';
    });
    setValues(initial);
    setError(null);
  }, [block]);

  function handleFieldChange(fieldId, value) {
    setValues((prev) => ({ ...prev, [fieldId]: value }));
  }

  async function handleSave() {
    setSaving(true);
    setError(null);

    const fields = block.fields.map((field) => ({
      field_id: field.id,
      value: values[field.id] ?? '',
    }));

    try {
      await onSave(block.id, fields);
    } catch (err) {
      setError(err.message || 'Failed to save fields.');
    } finally {
      setSaving(false);
    }
  }

  const classNames = [
    'field-editor',
    isOpen && 'field-editor--open',
    isDragging && 'field-editor--dragging',
    isDragOver && 'field-editor--drag-over',
  ]
    .filter(Boolean)
    .join(' ');

  return (
    <div className={classNames} {...dragHandlers}>
      <div className="field-editor__header" onClick={onToggle}>
        <div>
          <div className="field-editor__title">
            <span className="field-editor__drag-handle" title="Drag to reorder" onClick={(e) => e.stopPropagation()}>
              ⠿
            </span>
            <span className="tag">{pad(index + 1)}</span>
            &nbsp; {humanTemplateName(block.template.name)}
          </div>
          <div className="field-editor__meta">
            template: {block.template.slug}
            {!isOpen && ` · ${block.fields.length} field${block.fields.length === 1 ? '' : 's'}`}
          </div>
        </div>
        <div className="field-editor__toggle">
          <span>{isOpen ? 'Collapse' : 'Expand'}</span>
          <svg
            className="field-editor__chevron"
            width="12"
            height="8"
            viewBox="0 0 12 8"
            fill="none"
            xmlns="http://www.w3.org/2000/svg"
          >
            <path d="M1 1l5 5 5-5" stroke="currentColor" strokeWidth="1.5" strokeLinecap="square" />
          </svg>
        </div>
      </div>

      {isOpen && (
        <>
          <div className="field-editor__body">
            {block.fields.map((field) => (
              <div className="form-group" key={field.id}>
                <label className="form-label" htmlFor={`f-${block.id}-${field.id}`}>
                  {field.name}
                </label>
                <input
                  className="form-input"
                  type={field.type === 'image' ? 'url' : 'text'}
                  id={`f-${block.id}-${field.id}`}
                  placeholder={
                    field.type === 'image' ? 'https://example.com/image.jpg' : `Enter ${field.name.toLowerCase()}…`
                  }
                  value={values[field.id] ?? ''}
                  onChange={(event) => handleFieldChange(field.id, event.target.value)}
                />
              </div>
            ))}
            {error && <span className="form-error">{error}</span>}
          </div>
          <div className="field-editor__footer">
            <div className="shortcuts-hint">
              <span className="kbd">Esc</span> to close
            </div>
            <div className="field-editor__footer-actions">
              <button className="btn btn--ghost btn--sm" type="button" onClick={() => onRemove(block)}>
                Remove
              </button>
              <button className="btn btn--primary btn--sm" type="button" onClick={handleSave} disabled={saving}>
                {saving ? <span className="spinner" aria-hidden="true" /> : 'Save'}
              </button>
            </div>
          </div>
        </>
      )}
    </div>
  );
}
