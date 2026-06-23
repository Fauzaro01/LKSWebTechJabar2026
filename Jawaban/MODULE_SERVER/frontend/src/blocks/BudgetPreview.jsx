import { fieldValue } from '../lib/fields.js';
import ImageSlot from './ImageSlot.jsx';

function ChartIcon() {
  return (
    <svg width="28" height="28" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
      <rect x="1" y="1" width="30" height="30" stroke="currentColor" strokeWidth="1.5" />
      <path d="M6 22l6-8 5 5 5-7" stroke="currentColor" strokeWidth="1.5" strokeLinecap="square" strokeLinejoin="round" />
    </svg>
  );
}

export default function BudgetPreview({ block }) {
  const totalCost = fieldValue(block, 'total_cost');
  const chartImage = fieldValue(block, 'chart_image');
  const notes = fieldValue(block, 'notes');
  const currency = fieldValue(block, 'currency');

  const heading = totalCost ? `Total: ${totalCost}${currency ? ` ${currency}` : ''}` : 'Budget not set yet';

  return (
    <div className="preview-about">
      <ImageSlot
        value={chartImage}
        label="chart_image"
        icon={<ChartIcon />}
        placeholderClassName="preview-about__image-placeholder"
        imageClassName="preview-about__image-placeholder"
      />
      <div className="preview-about__body">
        <div className="preview-about__label">Budget</div>
        <h2 className="preview-about__heading">{heading}</h2>
        {notes && <p className="preview-about__description">{notes}</p>}
      </div>
    </div>
  );
}
