import { useEffect, useState } from 'react';
import Modal from './Modal.jsx';
import FormField from './FormField.jsx';
import { slugify } from '../lib/slug.js';

const EMPTY_FORM = { title: '', slug: '', summary: '' };

export default function ItineraryFormModal({ open, mode, initialValues, onClose, onSubmit }) {
  const [form, setForm] = useState(EMPTY_FORM);
  const [slugTouched, setSlugTouched] = useState(false);
  const [errors, setErrors] = useState({});
  const [submitting, setSubmitting] = useState(false);

  useEffect(() => {
    if (open) {
      setForm(initialValues || EMPTY_FORM);
      setSlugTouched(mode === 'edit');
      setErrors({});
    }
  }, [open, initialValues, mode]);

  function handleTitleChange(event) {
    const title = event.target.value;
    setForm((prev) => ({
      ...prev,
      title,
      slug: slugTouched ? prev.slug : slugify(title),
    }));
  }

  function handleSlugChange(event) {
    setSlugTouched(true);
    setForm((prev) => ({ ...prev, slug: event.target.value }));
  }

  async function handleSubmit() {
    setSubmitting(true);
    setErrors({});

    try {
      await onSubmit({
        title: form.title,
        slug: form.slug,
        summary: form.summary || null,
      });
    } catch (error) {
      setErrors(error.errors || {});
    } finally {
      setSubmitting(false);
    }
  }

  const fieldError = (field) => errors[field]?.[0];

  return (
    <Modal
      open={open}
      title={mode === 'edit' ? 'Edit Itinerary' : 'New Itinerary'}
      onClose={onClose}
      labelledBy="modal-itinerary-title"
      footer={
        <>
          <button className="btn btn--ghost" type="button" onClick={onClose} disabled={submitting}>
            Cancel
          </button>
          <button className="btn btn--primary" type="button" onClick={handleSubmit} disabled={submitting}>
            {submitting ? <span className="spinner" aria-hidden="true" /> : 'Save Itinerary'}
          </button>
        </>
      }
    >
      <FormField
        id="itinerary-title"
        label="Title"
        value={form.title}
        onChange={handleTitleChange}
        placeholder="e.g. Japan Spring Trip"
        error={fieldError('title')}
      />

      <FormField
        id="itinerary-slug"
        label="Slug"
        value={form.slug}
        onChange={handleSlugChange}
        placeholder="e.g. japan-spring-trip"
        error={fieldError('slug')}
        hint={!fieldError('slug') ? 'Auto-generated from title. Lowercase, no spaces.' : undefined}
      />

      <FormField
        id="itinerary-summary"
        label="Summary"
        as="textarea"
        optional
        value={form.summary || ''}
        onChange={(event) => setForm((prev) => ({ ...prev, summary: event.target.value }))}
        placeholder="Brief description of this trip…"
        error={fieldError('summary')}
      />
    </Modal>
  );
}
