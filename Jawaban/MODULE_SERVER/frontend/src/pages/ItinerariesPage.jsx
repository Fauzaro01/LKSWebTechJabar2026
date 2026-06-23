import { useCallback, useEffect, useState } from 'react';
import { Link, useNavigate } from 'react-router-dom';
import Navbar from '../components/Navbar.jsx';
import ItineraryFormModal from '../components/ItineraryFormModal.jsx';
import ConfirmDialog from '../components/ConfirmDialog.jsx';
import { usePageTitle } from '../hooks/usePageTitle.js';
import { useKeyboardShortcut } from '../hooks/useKeyboardShortcut.js';
import { itineraryApi } from '../lib/endpoints.js';
import { parseApiError } from '../lib/api.js';

export default function ItinerariesPage() {
  const navigate = useNavigate();

  usePageTitle('Itineraries');

  const [itineraries, setItineraries] = useState([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState(null);

  const [modalOpen, setModalOpen] = useState(false);
  const [modalMode, setModalMode] = useState('create');
  const [editingItinerary, setEditingItinerary] = useState(null);

  const [itineraryToDelete, setItineraryToDelete] = useState(null);
  const [deleting, setDeleting] = useState(false);
  const [originalSlug, setOriginalSlug] = useState(null);

  const fetchItineraries = useCallback(async () => {
    setLoading(true);
    setError(null);

    try {
      const { data } = await itineraryApi.list();
      setItineraries(data.data.itineraries);
    } catch (err) {
      setError(parseApiError(err).message);
    } finally {
      setLoading(false);
    }
  }, []);

  useEffect(() => {
    fetchItineraries();
  }, [fetchItineraries]);

  useKeyboardShortcut({ key: 'n', alt: true }, () => openCreateModal());

  function openCreateModal() {
    setModalMode('create');
    setEditingItinerary({ title: '', slug: '', summary: '' });
    setModalOpen(true);
  }

  function openEditModal(itinerary) {
    setModalMode('edit');
    setEditingItinerary({ title: itinerary.title, slug: itinerary.slug, summary: itinerary.summary || '' });
    setModalOpen(true);
    setOriginalSlug(itinerary.slug);
  }

  async function handleSubmitItinerary(payload) {
    try {
      if (modalMode === 'create') {
        const { data } = await itineraryApi.create(payload);
        setItineraries((prev) => [data.data, ...prev]);
      } else {
        const { data } = await itineraryApi.update(originalSlug, payload);
        setItineraries((prev) =>
          prev.map((item) => (item.slug === originalSlug ? data.data : item))
        );
      }
      setModalOpen(false);
    } catch (err) {
      throw parseApiError(err);
    }
  }

  async function confirmDelete() {
    if (!itineraryToDelete) return;

    setDeleting(true);
    try {
      await itineraryApi.remove(itineraryToDelete.slug);
      setItineraries((prev) => prev.filter((item) => item.slug !== itineraryToDelete.slug));
      setItineraryToDelete(null);
    } catch (err) {
      setError(parseApiError(err).message);
    } finally {
      setDeleting(false);
    }
  }

  return (
    <div className="app-layout">
      <Navbar />

      <main className="app-main">
        <div className="page-container">
          <div className="page-header">
            <div className="page-header__left">
              <h1 className="page-title">My Itineraries</h1>
              <p className="page-subtitle">
                {itineraries.length} itinerar{itineraries.length === 1 ? 'y' : 'ies'} · plan and organize your trips
              </p>
            </div>
            <div>
              <button className="btn btn--primary" type="button" onClick={openCreateModal}>
                <svg width="13" height="13" viewBox="0 0 13 13" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M6.5 1v11M1 6.5h11" stroke="currentColor" strokeWidth="1.5" strokeLinecap="square" />
                </svg>
                New Itinerary
                <span className="kbd">Alt+N</span>
              </button>
            </div>
          </div>

          {error && <div className="alert-banner" style={{ marginBottom: '1rem' }}>{error}</div>}

          {loading ? (
            <div className="loading-screen">
              <span className="spinner" aria-hidden="true" /> Loading itineraries…
            </div>
          ) : itineraries.length === 0 ? (
            <div className="empty-state">
              <div className="empty-state__icon">✈</div>
              <div className="empty-state__title">No itineraries yet</div>
              <p className="empty-state__text">
                Create your first itinerary to start planning your trip, block by block.
              </p>
              <button className="btn btn--primary" type="button" onClick={openCreateModal}>
                + New Itinerary
              </button>
            </div>
          ) : (
            <div className="pages-grid">
              {itineraries.map((itinerary) => (
                <div className="page-item" key={itinerary.id}>
                  <div className="page-item__info">
                    <span className="page-item__title">
                      <Link to={`/itineraries/${itinerary.slug}/builder`}>{itinerary.title}</Link>
                      <span className="page-item__title-arrow">→</span>
                    </span>
                    <div className="page-item__meta">
                      <span className="page-item__slug">/{itinerary.slug}</span>
                      {itinerary.summary && <span className="page-item__summary">{itinerary.summary}</span>}
                    </div>
                  </div>
                  <div className="page-item__actions">
                    <button
                      className="btn btn--ghost btn--sm"
                      type="button"
                      onClick={() => navigate(`/itineraries/${itinerary.slug}/builder`)}
                    >
                      Build
                    </button>
                    <button className="btn btn--ghost btn--sm" type="button" onClick={() => openEditModal(itinerary)}>
                      Edit
                    </button>
                    <button
                      className="btn btn--danger btn--sm"
                      type="button"
                      onClick={() => setItineraryToDelete(itinerary)}
                    >
                      Delete
                    </button>
                  </div>
                </div>
              ))}
            </div>
          )}
        </div>
      </main>

      <ItineraryFormModal
        open={modalOpen}
        mode={modalMode}
        initialValues={editingItinerary}
        onClose={() => setModalOpen(false)}
        onSubmit={handleSubmitItinerary}
      />

      <ConfirmDialog
        open={Boolean(itineraryToDelete)}
        title="Delete Itinerary"
        message={
          <>
            Are you sure you want to delete <strong>"{itineraryToDelete?.title}"</strong>?
            <br />
            This action cannot be undone.
          </>
        }
        confirmLabel="Ok, Delete"
        busy={deleting}
        onConfirm={confirmDelete}
        onCancel={() => setItineraryToDelete(null)}
      />
    </div>
  );
}
