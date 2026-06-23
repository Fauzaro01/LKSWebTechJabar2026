import { fieldValue } from '../lib/fields.js';

export default function OverviewPreview({ block, itinerarySummary }) {
  const destination = fieldValue(block, 'destination');
  const tripDates = fieldValue(block, 'trip_dates');
  const coverImage = fieldValue(block, 'cover_image');

  const subtitle = [tripDates, itinerarySummary].filter(Boolean).join(' · ');

  return (
    <div className="preview-hero">
      <h1 className="preview-hero__title">{destination || 'Untitled Destination'}</h1>
      {subtitle && <p className="preview-hero__subtitle">{subtitle}</p>}
      <div>
        <button className="btn btn--primary" type="button">
          View Trip
        </button>
      </div>
      {coverImage ? (
        <img className="preview-hero__image" src={coverImage} alt={destination || 'Cover'} />
      ) : (
        <div className="preview-hero__image-placeholder">No image URL provided</div>
      )}
    </div>
  );
}
