import { useCallback, useEffect, useRef, useState } from 'react';
import { Link, useNavigate, useParams } from 'react-router-dom';
import Navbar from '../components/Navbar.jsx';
import BlockFieldEditor from '../components/BlockFieldEditor.jsx';
import AddBlockPanel from '../components/AddBlockPanel.jsx';
import ConfirmDialog from '../components/ConfirmDialog.jsx';
import { usePageTitle } from '../hooks/usePageTitle.js';
import { useKeyboardShortcut } from '../hooks/useKeyboardShortcut.js';
import { itineraryApi, templateApi, blockApi } from '../lib/endpoints.js';
import { parseApiError } from '../lib/api.js';

export default function BuilderPage() {
  const { slug } = useParams();
  const navigate = useNavigate();

  const [itinerary, setItinerary] = useState(null);
  const [templates, setTemplates] = useState([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState(null);

  const [openBlockId, setOpenBlockId] = useState(null);
  const [blockToRemove, setBlockToRemove] = useState(null);
  const [removing, setRemoving] = useState(false);

  const [dragId, setDragId] = useState(null);
  const [dragOverId, setDragOverId] = useState(null);

  const addBlockSelectRef = useRef(null);

  usePageTitle('Itinerary Builder');

  const fetchAll = useCallback(async () => {
    setLoading(true);
    setError(null);

    try {
      const [itineraryRes, templatesRes] = await Promise.all([itineraryApi.get(slug), templateApi.list()]);
      setItinerary(itineraryRes.data.data);
      setTemplates(templatesRes.data.data.templates);
    } catch (err) {
      const parsed = parseApiError(err);
      if (parsed.status === 404) {
        navigate('/itineraries', { replace: true });
        return;
      }
      setError(parsed.message);
    } finally {
      setLoading(false);
    }
  }, [slug, navigate]);

  useEffect(() => {
    fetchAll();
  }, [fetchAll]);

  function toggleBlock(blockId) {
    setOpenBlockId((current) => (current === blockId ? null : blockId));
  }

  async function handleSaveFields(blockId, fields) {
    const { data } = await blockApi.updateFields(slug, blockId, { fields });
    const updatedBlock = data.data;

    setItinerary((prev) => ({
      ...prev,
      blocks: prev.blocks.map((block) =>
        block.id === blockId ? { ...block, fields: updatedBlock.fields } : block
      ),
    }));
  }

  async function handleAddBlock(templateId) {
    const nextPosition = (itinerary?.blocks.length || 0) + 1;

    try {
      await blockApi.add(slug, { template_id: templateId, position: nextPosition });
      await fetchAll();
      setOpenBlockId(null);
    } catch (err) {
      throw new Error(parseApiError(err).message);
    }
  }

  function requestRemove(block) {
    setBlockToRemove(block);
  }

  async function confirmRemove() {
    if (!blockToRemove) return;

    setRemoving(true);
    try {
      await blockApi.remove(slug, blockToRemove.id);
      setBlockToRemove(null);
      await fetchAll();
    } catch (err) {
      setError(parseApiError(err).message);
    } finally {
      setRemoving(false);
    }
  }

  function handleDragStart(blockId) {
    setDragId(blockId);
  }

  function handleDragOver(event, blockId) {
    event.preventDefault();
    if (blockId !== dragOverId) {
      setDragOverId(blockId);
    }
  }

  async function handleDrop(event, targetId) {
    event.preventDefault();
    setDragOverId(null);

    if (!dragId || dragId === targetId) {
      setDragId(null);
      return;
    }

    const blocks = [...itinerary.blocks];
    const fromIndex = blocks.findIndex((b) => b.id === dragId);
    const toIndex = blocks.findIndex((b) => b.id === targetId);
    const [moved] = blocks.splice(fromIndex, 1);
    blocks.splice(toIndex, 0, moved);

    setItinerary((prev) => ({ ...prev, blocks }));
    setDragId(null);

    try {
      await blockApi.reorder(slug, blocks.map((b) => b.id));
      await fetchAll();
    } catch (err) {
      setError(parseApiError(err).message);
      await fetchAll();
    }
  }

  useKeyboardShortcut(
    { key: 'b', alt: true },
    () => {
      addBlockSelectRef.current?.scrollIntoView({ behavior: 'smooth', block: 'center' });
      addBlockSelectRef.current?.querySelector('select')?.focus();
    },
    { enabled: !loading }
  );

  useKeyboardShortcut(
    { key: 'Escape' },
    () => setOpenBlockId(null),
    { enabled: openBlockId !== null }
  );

  if (loading) {
    return (
      <>
        <Navbar />
        <div className="loading-screen">
          <span className="spinner" aria-hidden="true" /> Loading itinerary…
        </div>
      </>
    );
  }

  if (error && !itinerary) {
    return (
      <>
        <Navbar />
        <div className="page-container">
          <div className="alert-banner">{error}</div>
        </div>
      </>
    );
  }

  return (
    <div className="app-layout">
      <Navbar />

      <div className="app-main">
        <div className="builder-layout">
          <div className="builder-main">
            <div className="builder-toolbar">
              <div className="builder-toolbar__left">
                <div className="builder-breadcrumb">
                  <Link to="/itineraries">Itineraries</Link>
                  <span>→</span>
                  <span>{itinerary.title}</span>
                </div>
                <div className="builder-toolbar__divider"></div>
                <span className="tag">
                  {itinerary.blocks.length} block{itinerary.blocks.length === 1 ? '' : 's'}
                </span>
              </div>
              <div className="navbar__actions">
                <Link to={`/itineraries/${slug}/preview`} className="btn btn--ghost btn--sm">
                  <svg width="13" height="13" viewBox="0 0 13 13" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path
                      d="M1 6.5C1 6.5 3 2 6.5 2S12 6.5 12 6.5 10 11 6.5 11 1 6.5 1 6.5z"
                      stroke="currentColor"
                      strokeWidth="1.5"
                      strokeLinejoin="round"
                    />
                    <circle cx="6.5" cy="6.5" r="1.75" stroke="currentColor" strokeWidth="1.5" />
                  </svg>
                  Preview
                </Link>
              </div>
            </div>

            <div className="builder-canvas">
              {error && <div className="alert-banner">{error}</div>}

              {itinerary.blocks.length === 0 && (
                <div className="empty-state">
                  <div className="empty-state__title">No blocks yet</div>
                  <p className="empty-state__text">
                    Use the panel below to add your first block to this itinerary.
                  </p>
                </div>
              )}

              {itinerary.blocks.map((block, index) => (
                <BlockFieldEditor
                  key={block.id}
                  block={block}
                  index={index}
                  isOpen={openBlockId === block.id}
                  onToggle={() => toggleBlock(block.id)}
                  onSave={handleSaveFields}
                  onRemove={requestRemove}
                  isDragging={dragId === block.id}
                  isDragOver={dragOverId === block.id}
                  dragHandlers={{
                    draggable: true,
                    onDragStart: () => handleDragStart(block.id),
                    onDragOver: (event) => handleDragOver(event, block.id),
                    onDrop: (event) => handleDrop(event, block.id),
                    onDragEnd: () => {
                      setDragId(null);
                      setDragOverId(null);
                    },
                  }}
                />
              ))}

              <AddBlockPanel ref={addBlockSelectRef} templates={templates} onAdd={handleAddBlock} />
            </div>
          </div>
        </div>
      </div>

      <ConfirmDialog
        open={Boolean(blockToRemove)}
        title="Remove Block"
        message={
          <>
            Remove <strong>"{blockToRemove ? blockToRemove.template.name.replace(/\s+Block$/i, '') : ''}"</strong> from
            this itinerary?
            <br />
            This action cannot be undone.
          </>
        }
        confirmLabel="Ok, Remove"
        busy={removing}
        onConfirm={confirmRemove}
        onCancel={() => setBlockToRemove(null)}
      />
    </div>
  );
}
