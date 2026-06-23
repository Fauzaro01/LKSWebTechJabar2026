import OverviewPreview from './OverviewPreview.jsx';
import DayPlanPreview from './DayPlanPreview.jsx';
import ActivitiesPreview from './ActivitiesPreview.jsx';
import AccommodationPreview from './AccommodationPreview.jsx';
import TransportPreview from './TransportPreview.jsx';
import BudgetPreview from './BudgetPreview.jsx';

export const BLOCK_PREVIEW_REGISTRY = {
  overview: OverviewPreview,
  'day-plan': DayPlanPreview,
  activities: ActivitiesPreview,
  accommodation: AccommodationPreview,
  transport: TransportPreview,
  budget: BudgetPreview,
};

/**
 * Generic fallback renderer for any template slug not in the
 * registry above — shows every field as a plain label/value row so
 * the preview never breaks even if new templates are added later.
 */
export function GenericPreview({ block }) {
  return (
    <div className="preview-text">
      {block.fields.map((field) => (
        <p key={field.id}>
          <strong>{field.name}:</strong> {field.value || '—'}
        </p>
      ))}
    </div>
  );
}
