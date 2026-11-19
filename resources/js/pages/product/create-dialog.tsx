import { useState } from 'react';
import type { FormEvent } from 'react';
import { useForm } from '@inertiajs/react';

import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogHeader,
    DialogTitle,
    DialogTrigger,
} from '@/components/ui/dialog';

import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';

import { Plus } from 'lucide-react';
import { useRoute } from '@/lib/route-ziggy';
import { toast } from 'sonner';

interface Category {
    id: number;
    name: string;
}

interface Store {
    id: number;
    store_code: string;
    name: string;
}

interface Props {
    categories: Category[];
    stores: Store[];
}

interface ProductForm {
    product_code: string;
    category_id: string;
    name: string;
    description: string;
    unit: string;
    unit2: string;
    store_id: string;
    stock: number;
    conv2: string;
    price_all: number;
    price: number;
    discount: number;
    barcode: string;
    image: File | null;
}

const initialValues: ProductForm = {
    product_code: '',
    category_id: '',
    name: '',
    description: '',
    unit: 'pcs',
    unit2: '',
    store_id: '',
    stock: 0,
    conv2: '',
    price_all: 0,
    price: 0,
    discount: 0,
    barcode: '',
    image: null,
};

export function CreateProductDialog({ categories, stores }: Props) {
    const [open, setOpen] = useState(false);
    const route = useRoute();

    const { data, setData, post, processing, errors, reset } =
        useForm<ProductForm>(initialValues);

    const handleSubmit = (e: FormEvent) => {
        e.preventDefault();

        post(route('product.store'), {
            forceFormData: true,

            onSuccess: () => {
                toast.success('Product berhasil ditambahkan!', {
                    description: `${data.name} berhasil disimpan.`,
                });

                reset();
                setOpen(false);
            },

            onError: (errors) => {
                const firstError = Object.values(errors)[0];

                toast.error('Gagal menambahkan product', {
                    description: firstError || 'Periksa kembali data input.',
                });
            },
        });
    };
    const fieldError = (name: keyof ProductForm) => {
        const error = errors[name] as string | undefined;

        return error ? (
            <p className="text-xs text-destructive">{error}</p>
        ) : null;
    };

    return (
        <Dialog open={open} onOpenChange={setOpen}>
            <DialogTrigger asChild>
                <Button className="cursor-pointer">
                    <Plus className="mr-2 h-4 w-4" />
                    Add Product
                </Button>
            </DialogTrigger>

            <DialogContent className="max-h-[90vh] overflow-y-auto sm:max-w-3xl">
                <DialogHeader>
                    <DialogTitle>Add New Product</DialogTitle>
                    <DialogDescription>
                        Masukkan informasi produk dan harga toko.
                    </DialogDescription>
                </DialogHeader>

                <form onSubmit={handleSubmit} className="space-y-5">
                    {/* PRODUCT INFORMATION */}

                    <div className="space-y-3">
                        <h3 className="text-sm font-semibold">
                            Product Information
                        </h3>

                        <div className="grid gap-3 sm:grid-cols-2">
                            <div className="space-y-1">
                                <Label>Product Code *</Label>
                                <Input
                                    value={data.product_code}
                                    onChange={(e) =>
                                        setData('product_code', e.target.value)
                                    }
                                    placeholder="GA9X12X24"
                                />
                                {fieldError('product_code')}
                            </div>

                            <div className="space-y-1">
                                <Label>Category *</Label>
                                <select
                                    className="h-9 w-full rounded-md border bg-background px-3 text-sm"
                                    value={data.category_id}
                                    onChange={(e) =>
                                        setData('category_id', e.target.value)
                                    }
                                >
                                    <option value="">Pilih kategori</option>

                                    {categories.map((category) => (
                                        <option
                                            key={category.id}
                                            value={category.id}
                                        >
                                            {category.name}
                                        </option>
                                    ))}
                                </select>
                                {fieldError('category_id')}
                            </div>

                            <div className="space-y-1 sm:col-span-2">
                                <Label>Product Name *</Label>
                                <Input
                                    value={data.name}
                                    onChange={(e) =>
                                        setData('name', e.target.value)
                                    }
                                    placeholder="Nama produk"
                                />
                                {fieldError('name')}
                            </div>

                            <div className="space-y-1 sm:col-span-2">
                                <Label>Description</Label>
                                <textarea
                                    className="min-h-20 w-full rounded-md border bg-background p-3 text-sm"
                                    value={data.description}
                                    onChange={(e) =>
                                        setData('description', e.target.value)
                                    }
                                    placeholder="Deskripsi produk..."
                                />
                                {fieldError('description')}
                            </div>

                            <div className="space-y-1">
                                <Label>Unit</Label>
                                <Input
                                    value={data.unit}
                                    onChange={(e) =>
                                        setData('unit', e.target.value)
                                    }
                                    placeholder="pcs"
                                />
                            </div>

                            <div className="space-y-1">
                                <Label>Unit 2</Label>
                                <Input
                                    value={data.unit2}
                                    onChange={(e) =>
                                        setData('unit2', e.target.value)
                                    }
                                    placeholder="box"
                                />
                            </div>
                        </div>
                    </div>

                    <div className="border-t" />

                    {/* STORE INFORMATION */}

                    <div className="space-y-3">
                        <h3 className="text-sm font-semibold">
                            Store Information
                        </h3>

                        <div className="grid gap-3 sm:grid-cols-2">
                            <div className="space-y-1 sm:col-span-2">
                                <Label>Store *</Label>

                                <select
                                    className="h-9 w-full rounded-md border bg-background px-3 text-sm"
                                    value={data.store_id}
                                    onChange={(e) =>
                                        setData('store_id', e.target.value)
                                    }
                                >
                                    <option value="">Pilih toko</option>

                                    {stores.map((store) => (
                                        <option key={store.id} value={store.id}>
                                            {store.store_code} - {store.name}
                                        </option>
                                    ))}
                                </select>
                                {fieldError('store_id')}
                            </div>

                            <div className="space-y-1">
                                <Label>Initial Stock *</Label>
                                <Input
                                    type="number"
                                    min="0"
                                    value={data.stock}
                                    onChange={(e) =>
                                        setData('stock', Number(e.target.value))
                                    }
                                />
                                {fieldError('stock')}
                            </div>

                            <div className="space-y-1">
                                <Label>Conversion (Unit 2)</Label>
                                <Input
                                    value={data.conv2}
                                    onChange={(e) =>
                                        setData('conv2', e.target.value)
                                    }
                                    placeholder="10"
                                />
                                {fieldError('conv2')}
                            </div>

                            <div className="space-y-1">
                                <Label>Cost Price *</Label>
                                <Input
                                    type="number"
                                    min="0"
                                    value={data.price_all}
                                    onChange={(e) =>
                                        setData(
                                            'price_all',
                                            Number(e.target.value),
                                        )
                                    }
                                />
                                {fieldError('price_all')}
                            </div>

                            <div className="space-y-1">
                                <Label>Selling Price *</Label>
                                <Input
                                    type="number"
                                    min="0"
                                    value={data.price}
                                    onChange={(e) =>
                                        setData('price', Number(e.target.value))
                                    }
                                />
                                {fieldError('price')}
                            </div>

                            <div className="space-y-1">
                                <Label>Discount</Label>
                                <Input
                                    type="number"
                                    min="0"
                                    value={data.discount}
                                    onChange={(e) =>
                                        setData(
                                            'discount',
                                            Number(e.target.value),
                                        )
                                    }
                                />
                                {fieldError('discount')}
                            </div>
                        </div>
                    </div>

                    <div className="border-t" />

                    {/* ADDITIONAL INFORMATION */}

                    <div className="space-y-3">
                        <h3 className="text-sm font-semibold">
                            Additional Information
                        </h3>

                        <div className="grid gap-3 sm:grid-cols-2">
                            <div className="space-y-1">
                                <Label>Barcode</Label>
                                <Input
                                    value={data.barcode}
                                    onChange={(e) =>
                                        setData('barcode', e.target.value)
                                    }
                                    placeholder="Kosongkan untuk otomatis"
                                />
                                {fieldError('barcode')}
                            </div>

                            <div className="space-y-1">
                                <Label>Product Image</Label>
                                <Input
                                    type="file"
                                    accept="image/*"
                                    onChange={(e) =>
                                        setData(
                                            'image',
                                            e.target.files?.[0] ?? null,
                                        )
                                    }
                                />
                                {fieldError('image')}
                            </div>
                        </div>
                    </div>

                    {/* ACTIONS */}

                    <div className="flex justify-end gap-2 border-t pt-4">
                        <Button
                            type="button"
                            variant="outline"
                            onClick={() => setOpen(false)}
                        >
                            Cancel
                        </Button>

                        <Button type="submit" disabled={processing}>
                            {processing ? 'Saving...' : 'Save Product'}
                        </Button>
                    </div>
                </form>
            </DialogContent>
        </Dialog>
    );
}
