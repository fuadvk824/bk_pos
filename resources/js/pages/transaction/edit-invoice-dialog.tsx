import { useEffect, useState } from 'react';
import { router } from '@inertiajs/react';
import { toast } from 'sonner';

import {
    Dialog,
    DialogContent,
    DialogHeader,
    DialogTitle,
    DialogFooter,
} from '@/components/ui/dialog';

import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Button } from '@/components/ui/button';

import { useRoute } from '@/lib/route-ziggy';
import { Transaction } from '@/types/custom/transaction';

interface Props {
    open: boolean;
    onOpenChange: (open: boolean) => void;
    transaction: Transaction | null;
}

export default function EditInvoiceDialog({
    open,
    onOpenChange,
    transaction,
}: Props) {
    const route = useRoute();

    const [invoiceNumber, setInvoiceNumber] = useState('');
    const [processing, setProcessing] = useState(false);

    useEffect(() => {
        if (transaction) {
            setInvoiceNumber(transaction.invoice_number);
        }
    }, [transaction]);

    const handleSubmit = () => {
        if (!transaction) return;

        setProcessing(true);

        router.put(
            route('transaction.update-invoice', transaction.id),
            {
                invoice_number: invoiceNumber,
            },
            {
                preserveScroll: true,

                onSuccess: () => {
                    toast.success('Invoice number berhasil diperbarui.');
                    onOpenChange(false);
                },

                onError: (errors) => {
                    toast.error(
                        errors.invoice_number ?? 'Gagal mengubah invoice.',
                    );
                },

                onFinish: () => setProcessing(false),
            },
        );
    };

    return (
        <Dialog open={open} onOpenChange={onOpenChange}>
            <DialogContent>
                <DialogHeader>
                    <DialogTitle>Edit Invoice Number</DialogTitle>
                </DialogHeader>

                <div className="space-y-2">
                    <Label>Invoice Number</Label>

                    <Input
                        value={invoiceNumber}
                        onChange={(e) => setInvoiceNumber(e.target.value)}
                        placeholder="Masukkan invoice number"
                    />
                </div>

                <DialogFooter>
                    <Button
                        variant="outline"
                        onClick={() => onOpenChange(false)}
                        disabled={processing}
                    >
                        Batal
                    </Button>

                    <Button
                        onClick={handleSubmit}
                        disabled={processing || !invoiceNumber.trim()}
                    >
                        {processing ? 'Menyimpan...' : 'Simpan'}
                    </Button>
                </DialogFooter>
            </DialogContent>
        </Dialog>
    );
}
