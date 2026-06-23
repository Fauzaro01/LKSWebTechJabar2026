import { useCallback, useEffect, useState } from 'react';
import { Link, useNavigate, useParams } from 'react-router-dom';
import Navbar from '../components/Navbar.jsx';
import { usePageTitle } from '../hooks/usePageTitle.js';
import { itineraryApi } from '../lib/endpoints.js';
import { parseApiError } from '../lib/api.js';
import { BLOCK_PREVIEW_REGISTRY, GenericPreview } from '../blocks/index.jsx';

export default function PreviewPage() {
  const { slug } = useParams();
  const navigate = useNavigate();

  const [itinerary, setItinerary] = useState(null);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState(null);

  usePageTitle(itinerary ? `Preview: ${itinerary.title}` : 'Preview');

  const fetchItinerary = useCallback(async () => {
    setLoading(true);
    setError(null);

    try {
      const { data } = await itineraryApi.get(slug);
      setItinerary(data.data);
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
    fetchItinerary();
  }, [fetchItinerary]);

  let dayCounter = 0;

  return (
    <>
      <Navbar />
      <div className="preview-layout">
        <div className="preview-topbar">
          <div className="preview-topbar__info">
            <span className="preview-topbar__badge">Preview</span>
            <span className="preview-topbar__title">{itinerary?.title || slug}</span>
            <span className="preview-topbar__slug">/{slug}</span>
          </div>
          <Link to={`/itineraries/${slug}/builder`} className="btn btn--ghost btn--sm">
            <svg width="13" height="13" viewBox="0 0 13 13" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M8 2L3 6.5 8 11" stroke="currentColor" strokeWidth="1.5" strokeLinecap="square" strokeLinejoin="round" />
            </svg>
            Back to Builder
          </Link>
        </div>

        <div className="preview-content">
          {loading && (
            <div className="loading-screen">
              <span className="spinner" aria-hidden="true" /> Loading preview…
            </div>
          )}

          {error && <div className="alert-banner">{error}</div>}

          {!loading && !error && itinerary?.blocks.length === 0 && (
            <div className="empty-state">
              <div className="empty-state__title">No blocks yet</div>
              <p className="empty-state__text">
                Head back to the builder and add at least one block to preview this itinerary.
              </p>
            </div>
          )}

          {!loading &&
            !error &&
            itinerary?.blocks.map((block) => {
              const Renderer = BLOCK_PREVIEW_REGISTRY[block.template.slug] || GenericPreview;

              if (block.template.slug === 'day-plan') {
                dayCounter += 1;
              }

              return (
                <div className="preview-section" key={block.id}>
                  <div className="preview-section__label">
                    <span className="preview-section__num">{String(block.position).padStart(2, '0')}</span>
                    <span className="preview-section__template-name">{block.template.slug}</span>
                  </div>
                  <div className="preview-section__body">
                    <Renderer block={block} itinerarySummary={itinerary.summary} dayNumber={dayCounter} />
                  </div>
                </div>
              );
            })}
        </div>
      </div>
    </>
  );
}
