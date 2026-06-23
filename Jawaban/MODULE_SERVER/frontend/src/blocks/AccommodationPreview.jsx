import { fieldValue } from '../lib/fields.js';
import ImageSlot from './ImageSlot.jsx';

function HotelIcon() {
  return (
    <svg width="32" height="32" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
      <rect x="1" y="1" width="30" height="30" stroke="currentColor" strokeWidth="1.5" />
      <circle cx="10" cy="11" r="3" stroke="currentColor" strokeWidth="1.5" />
      <path d="M1 22l8-7 6 5 5-4 11 9" stroke="currentColor" strokeWidth="1.5" strokeLinecap="square" />
    </svg>
  );
}

export default function AccommodationPreview({ block }) {
  const hotelName = fieldValue(block, 'hotel_name');
  const address = fieldValue(block, 'address');
  const checkIn = fieldValue(block, 'check_in');
  const hotelImage = fieldValue(block, 'hotel_image');

  const subtitle = [address, checkIn && `Check-in: ${checkIn}`].filter(Boolean).join(' · ');

  return (
    <div className="preview-hero-section">
      <div className="preview-hero-section__content">
        <h2 className="preview-hero-section__title">{hotelName || 'Untitled Stay'}</h2>
        {subtitle && <p className="preview-hero-section__subtitle">{subtitle}</p>}
        <button className="btn btn--primary" type="button">
          View on Map →
        </button>
      </div>
      <ImageSlot
        value={hotelImage}
        label="hotel_image"
        icon={<HotelIcon />}
        placeholderClassName="preview-hero-section__image-placeholder"
        imageClassName="preview-hero-section__image-placeholder"
      />
    </div>
  );
}
