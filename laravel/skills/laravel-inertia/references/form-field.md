# FormField

`resources/js/components/form-field.tsx`, built on shadcn's `field` component.

```tsx
import { useId, type ReactNode } from 'react';

import { Field, FieldDescription, FieldError, FieldLabel } from '@/components/ui/field';

export type FormControlProps = {
    id: string;
    name: string;
    'aria-invalid': true | undefined;
    'aria-describedby': string | undefined;
};

export function FormField({
    name,
    label,
    error,
    description,
    aside,
    children,
}: {
    name: string;
    label: string;
    error: string | undefined;
    description?: string;
    aside?: ReactNode;
    children: (control: FormControlProps) => ReactNode;
}) {
    const id = useId();
    const descriptionId = description ? `${id}-description` : undefined;
    const errorId = error ? `${id}-error` : undefined;
    const describedBy = [descriptionId, errorId].filter(Boolean).join(' ');

    return (
        <Field data-invalid={error ? true : undefined}>
            <div className="flex items-center justify-between">
                <FieldLabel htmlFor={id}>{label}</FieldLabel>
                {aside}
            </div>
            {children({
                id,
                name,
                'aria-invalid': error ? true : undefined,
                'aria-describedby': describedBy || undefined,
            })}
            {description && <FieldDescription id={descriptionId}>{description}</FieldDescription>}
            <FieldError id={errorId}>{error}</FieldError>
        </Field>
    );
}
```
