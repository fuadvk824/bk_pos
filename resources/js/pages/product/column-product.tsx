import { router } from '@inertiajs/react';
import type { ColumnDef } from '@tanstack/react-table';
import { MoreHorizontal, Eye } from 'lucide-react';
import { Button } from '@/components/ui/button';
import { Product } from '@/types/custom/product';
import { useRoute } from '@/lib/route-ziggy';

export const columnProducts = (): ColumnDef<Product>[] => [
    {
        accessorKey: 'product_code',
        header: 'Kode Produk',
    },

    {
        accessorKey: 'image',
        header: 'Image',
        cell: ({ row }) => {
            const image = row.getValue('image') as string | null;
            const name = row.original.name;

            return image ? (
                <img
                    src={image}
                    alt={name}
                    loading="lazy"
                    className="h-12 w-12 rounded-md border object-cover"
                    onError={(e) => {
                        e.currentTarget.style.display = 'none';
                    }}
                />
            ) : (
                <div className="flex h-12 w-12 items-center justify-center rounded-md border bg-muted text-xs text-muted-foreground">
                    No Image
                </div>
            );
        },
    },

    {
        accessorKey: 'name',
        header: 'Nama Produk',
    },
    {
        accessorKey: 'category',
        header: 'Kategori',
    },
    {
        accessorKey: 'stock_all',
        header: 'Stock',
    },
    {
        accessorKey: 'unit',
        header: 'Unit',
        cell: ({ row }) => {
            const { unit, unit2 } = row.original;

            return (
                <div className="flex flex-col">
                    <span>{unit ?? '-'}</span>
                    {unit2 && (
                        <span className="text-xs text-muted-foreground">
                            {unit2}
                        </span>
                    )}
                </div>
            );
        },
    },
    {
        id: 'actions',
        header: 'Action',
        cell: ({ row }) => {
            const route = useRoute();
            const product = row.original;

            return (
                <Button
                    size="sm"
                    variant="outline"
                    onClick={() =>
                        router.get(route('product.show', product.id))
                    }
                    className="cursor-pointer hover:scale-105"
                >
                    <Eye className="h-4 w-4" /> Detail
                </Button>
            );
        },
    },
];
