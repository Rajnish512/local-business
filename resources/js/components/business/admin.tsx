import { Head, Link, router } from '@inertiajs/react';
import type { ReactNode } from 'react';
import { Button } from '@/components/ui/button';

export function AdminPage({
    title,
    action,
    children,
}: {
    title: string;
    action?: ReactNode;
    children: ReactNode;
}) {
    return (
        <>
            <Head title={title} />
            <header className="mb-6 flex flex-wrap items-center justify-between gap-3">
                <h1 className="text-3xl font-bold tracking-tight">{title}</h1>
                {action}
            </header>
            {children}
        </>
    );
}

export function AdminLink({
    href,
    children,
}: {
    href: string;
    children: ReactNode;
}) {
    return (
        <Button asChild variant="outline">
            <Link href={href}>{children}</Link>
        </Button>
    );
}

export function DeleteButton({ href, label }: { href: string; label: string }) {
    return (
        <Button
            type="button"
            size="sm"
            variant="destructive"
            onClick={() => {
                if (window.confirm('Delete ' + label + '?'))
                    router.delete(href, { preserveScroll: true });
            }}
        >
            Delete
        </Button>
    );
}

export function Field({
    name,
    error,
    children,
}: {
    name: string;
    error?: string;
    children: ReactNode;
}) {
    return (
        <label className="grid gap-1.5 text-sm font-medium">
            {name}
            {children}
            {error && (
                <span role="alert" className="text-destructive">
                    {error}
                </span>
            )}
        </label>
    );
}

export function SaveButton({
    busy,
    label = 'Save',
}: {
    busy: boolean;
    label?: string;
}) {
    return (
        <Button disabled={busy} type="submit">
            {busy ? 'Saving…' : label}
        </Button>
    );
}

export function AdminList({ children }: { children: ReactNode }) {
    return <ul className="divide-y rounded-xl border bg-card">{children}</ul>;
}

export const panel = 'space-y-4 rounded-xl border bg-card p-5 admin-form';
