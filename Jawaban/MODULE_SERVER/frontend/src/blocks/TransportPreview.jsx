import { fieldValue } from '../lib/fields.js';
import ImageSlot from './ImageSlot.jsx';

function ModeIcon() {
  return (
    <svg width="14" height="14" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
      <path d="M1 3h14v10H1z" stroke="currentColor" strokeWidth="1.5" />
      <path d="M1 3l7 6 7-6" stroke="currentColor" strokeWidth="1.5" strokeLinecap="square" />
    </svg>
  );
}

function DepartureIcon() {
  return (
    <svg width="14" height="14" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
      <path
        d="M2 2h4l1.5 3.5-2 1.5c.9 1.8 2.5 3.4 4.3 4.3l1.5-2L15 10.5V14c0 .6-.4 1-1 1C5.7 15 1 10.3 1 3c0-.6.4-1 1-1z"
        stroke="currentColor"
        strokeWidth="1.5"
        strokeLinejoin="round"
      />
    </svg>
  );
}

function MapIcon() {
  return (
    <svg width="28" height="28" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
      <path d="M16 3C11 3 7 7 7 12c0 7 9 17 9 17s9-10 9-17c0-5-4-9-9-9z" stroke="currentColor" strokeWidth="1.5" />
      <circle cx="16" cy="12" r="3" stroke="currentColor" strokeWidth="1.5" />
    </svg>
  );
}

export default function TransportPreview({ block }) {
  const mode = fieldValue(block, 'mode');
  const departureTime = fieldValue(block, 'departure_time');
  const routeMap = fieldValue(block, 'route_map');

  return (
    <div className="preview-contact">
      <div className="preview-contact__left">
        <h2 className="preview-contact__title">Getting Around</h2>
        <div className="preview-contact__details">
          {mode && (
            <div className="preview-contact__detail">
              <div className="preview-contact__detail-icon">
                <ModeIcon />
              </div>
              <span className="preview-contact__detail-value">{mode}</span>
            </div>
          )}
          {departureTime && (
            <div className="preview-contact__detail">
              <div className="preview-contact__detail-icon">
                <DepartureIcon />
              </div>
              <span className="preview-contact__detail-value">Departure: {departureTime}</span>
            </div>
          )}
          {!mode && !departureTime && (
            <span className="preview-contact__detail-value">No transport details yet.</span>
          )}
        </div>
      </div>
      <ImageSlot
        value={routeMap}
        label="route_map"
        icon={<MapIcon />}
        placeholderClassName="preview-contact__map-placeholder"
        imageClassName="preview-contact__map-placeholder"
      />
    </div>
  );
}
