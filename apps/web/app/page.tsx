import { BRANDING } from '@asra/core';

export default function HomePage(): JSX.Element {
  return (
    <section className="w-full rounded-xl bg-pearl-50 p-10 text-center shadow-sm ring-1 ring-pearl-300">
      <p className="text-sm font-medium text-pastelGreen-600">{BRANDING.name}</p>
      <h1 className="mt-3 text-3xl font-bold text-pastelGreen-700">
        {BRANDING.nameFa} — به‌زودی
      </h1>
      <p className="mt-4 leading-8 text-ink-700">
        اسکلت پروژه آماده است. ربات، مینی‌اپ و پنل مدیریت در فازهای بعدی اضافه می‌شوند.
      </p>
      <p className="mt-2 text-xs text-ink-500" dir="ltr">
        {BRANDING.name} — coming soon
      </p>
    </section>
  );
}
