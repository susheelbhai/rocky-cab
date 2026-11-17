import Button from '@/components/ui/button/button';
import { type PricingOrderDetail } from './types';

export default function OrderActions({ data }: { data: PricingOrderDetail }) {
    const otherStatuses = data.statuses.filter((s) => s !== data.status);

    return (
        <div className="mt-4 rounded-div border border-border bg-card p-4">
            <div className="mb-3 text-sm font-semibold">Update Status</div>
            <div className="flex flex-wrap gap-2">
                {otherStatuses.map((status) => (
                    <Button
                        key={status}
                        method="post"
                        href={route('admin.pricing-order.status', data.id)}
                        data={{ status }}
                        text={`Mark ${status}`}
                        style={status === 'cancelled' ? 'destructive' : 'primary'}
                        confirmTitle={`Mark order as ${status}?`}
                        confirmText="The order status will be updated."
                        confirmButtonText={`Yes, mark ${status}`}
                    />
                ))}

                <Button
                    method="delete"
                    href={route('admin.pricing-order.destroy', data.id)}
                    text="Delete"
                    style="destructive"
                    confirmTitle="Delete this order?"
                    confirmText="This action cannot be undone."
                    confirmButtonText="Yes, delete it"
                />
            </div>
        </div>
    );
}
