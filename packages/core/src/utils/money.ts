import { DEFAULTS, LIMITS } from '../config/constants.js';

/**
 * Money is ALWAYS an integer number of Toman. Never a float, never a decimal
 * in the database. 1 Toman = 10 Rial.
 */
export class MoneyError extends Error {
  constructor(message: string) {
    super(message);
    this.name = 'MoneyError';
  }
}

const PERSIAN_DIGITS = '۰۱۲۳۴۵۶۷۸۹';
const ARABIC_DIGITS = '٠١٢٣٤٥٦٧٨٩';

/** Validates an integer Toman amount and returns it unchanged. */
export function assertToman(value: number, field = 'amount'): number {
  if (!Number.isFinite(value)) {
    throw new MoneyError(`${field} must be a finite number`);
  }
  if (!Number.isInteger(value)) {
    throw new MoneyError(`${field} must be an integer number of Toman (no fractions)`);
  }
  if (value < 0) {
    throw new MoneyError(`${field} must not be negative`);
  }
  if (value > LIMITS.TOMAN_MAX) {
    throw new MoneyError(`${field} must not exceed ${LIMITS.TOMAN_MAX} Toman`);
  }
  return value;
}

/** 1 Toman = 10 Rial, in both directions, without floating point drift. */
export function tomanToRial(toman: number): number {
  assertToman(toman);
  const rial = toman * DEFAULTS.TOMAN_PER_RIAL;
  if (!Number.isSafeInteger(rial)) {
    throw new MoneyError('rial value exceeds the safe integer range');
  }
  return rial;
}

/** Converts Rial to Toman. Rial values that are not a whole Toman are refused. */
export function rialToToman(rial: number, field = 'rial'): number {
  if (!Number.isSafeInteger(rial)) {
    throw new MoneyError(`${field} must be a safe integer`);
  }
  if (rial < 0) {
    throw new MoneyError(`${field} must not be negative`);
  }
  if (rial % DEFAULTS.TOMAN_PER_RIAL !== 0) {
    throw new MoneyError(`${field} is not a whole number of Toman`);
  }
  return rial / DEFAULTS.TOMAN_PER_RIAL;
}

/**
 * Parses user input (or an API string such as "150000.00") into integer Toman.
 * Persian/Arabic digits and thousand separators are accepted; fractions are not.
 */
export function parseToman(input: string | number, field = 'amount'): number {
  const parsed =
    typeof input === 'number'
      ? input
      : Number(
          input
            .trim()
            .replace(/[۰-۹]/g, (digit) => String(PERSIAN_DIGITS.indexOf(digit)))
            .replace(/[٠-٩]/g, (digit) => String(ARABIC_DIGITS.indexOf(digit)))
            .replace(/[\u066B\u066C,\u060C\s]/g, ''),
        );
  if (!Number.isFinite(parsed)) {
    throw new MoneyError(`${field} is not a number`);
  }
  return assertToman(parsed, field);
}

export function addToman(...values: readonly number[]): number {
  const total = values.reduce<number>((sum, value) => sum + assertToman(value), 0);
  return assertToman(total);
}

export function sumToman(values: Iterable<number>): number {
  let total = 0;
  for (const value of values) total += assertToman(value);
  return assertToman(total);
}

export interface FormatTomanOptions {
  readonly withUnit?: boolean;
  readonly locale?: string;
}

/** Persian-formatted Toman, e.g. `۱۵۰٬۰۰۰ تومان`. */
export function formatToman(toman: number, options: FormatTomanOptions = {}): string {
  const { withUnit = true, locale = 'fa-IR' } = options;
  assertToman(toman);
  const number = new Intl.NumberFormat(locale).format(toman);
  return withUnit ? `${number} ${DEFAULTS.CURRENCY_FA}` : number;
}
