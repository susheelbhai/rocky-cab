// Fleet detail booking v1 — booking form card with the vehicle preselected
import BookingForm from '../../../booking/BookingForm';
import { type BookingComponentProps } from '../components/types';

export default function BookingV1({ booking }: BookingComponentProps) {
    return (
        <div className="rounded-div border border-border bg-card p-5">
            <h2 className="mb-4 text-xl font-bold text-card-foreground">Book This Vehicle</h2>
            <BookingForm booking={booking} />
        </div>
    );
}
