import { forwardRef, useState } from 'react';

const AddBlockPanel = forwardRef(function AddBlockPanel({ templates, onAdd }, ref) {
  const [templateId, setTemplateId] = useState('');
  const [adding, setAdding] = useState(false);
  const [error, setError] = useState(null);

  async function handleAdd() {
    if (!templateId) return;

    setAdding(true);
    setError(null);

    try {
      await onAdd(Number(templateId));
      setTemplateId('');
    } catch (err) {
      setError(err.message || 'Failed to add block.');
    } finally {
      setAdding(false);
    }
  }

  return (
    <div className="add-section-panel" ref={ref}>
      <div className="add-section-panel__header">
        <span className="add-section-panel__title">Add Block</span>
        <span className="kbd">Alt+B</span>
      </div>
      <div className="form-wrap">
        <div className="add-section-panel__body">
          <div className="form-group" style={{ flex: 1 }}>
            <label className="form-label" htmlFor="block-template">
              Block Template
            </label>
            <select
              className="form-input"
              id="block-template"
              name="template_id"
              value={templateId}
              onChange={(event) => setTemplateId(event.target.value)}
            >
              <option value="" disabled>
                Choose a template…
              </option>
              {templates.map((template) => (
                <option key={template.id} value={template.id}>
                  {template.slug} — {template.name}
                </option>
              ))}
            </select>
          </div>
          <button
            className="btn btn--primary"
            type="button"
            style={{ alignSelf: 'flex-start' }}
            onClick={handleAdd}
            disabled={!templateId || adding}
          >
            {adding ? <span className="spinner" aria-hidden="true" /> : 'Add'}
          </button>
        </div>
        {error && <span className="form-error">{error}</span>}
      </div>
    </div>
  );
});

export default AddBlockPanel;
