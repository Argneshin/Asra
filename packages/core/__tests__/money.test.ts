import { describe, expect, it } from 'vitest';
import {
  MoneyError,
  addToman,
  assertToman,
  formatToman,
  parseToman,
  rialToToman,
  sumToman,
  tomanToRial,
} from '../src/utils/money';

describe('integer Toman money', () => {
  it('treats 1 Toman as 10 Rial in both directions', () => {
    expect(tomanToRial(150_000)).toBe(1_500_000);
    expect(rialToToman(1_500_000)).toBe(150_000);
    expect(rialToToman(0)).toBe(0);
    expect(assertToman(42)).toBe(42);
  });

  it('refuses rial amounts that are not a whole Toman', () => {
    expect(() => rialToToman(15)).toThrow(MoneyError);
    expect(() => rialToToman(-10)).toThrow(MoneyError);
    expect(() => rialToToman(1.5)).toThrow(MoneyError);
  });

  it('parses decimal strings without float drift', () => {
    expect(Number('150000.00')).toBe(150000);
    expect(parseToman('150000.00')).toBe(150_000);
    expect(parseToman(' ۱۵۰٬۰۰۰ ')).toBe(150_000);
    expect(parseToman('1,500,000')).toBe(1_500_000);
    expect(parseToman(2_500)).toBe(2_500);
    expect(parseToman('0')).toBe(0);
  });

  it('refuses fractional, negative and oversized amounts', () => {
    expect(() => parseToman('1000.5')).toThrow(MoneyError);
    expect(() => parseToman(1.5)).toThrow(MoneyError);
    expect(() => parseToman(-1)).toThrow(MoneyError);
    expect(() => parseToman(100_000_000_001)).toThrow(MoneyError);
    expect(() => parseToman('not money')).toThrow(MoneyError);
  });

  it('round-trips integers without drift', () => {
    for (const toman of [0, 1, 7, 12_345, 999_999_999]) {
      expect(rialToToman(tomanToRial(toman))).toBe(toman);
    }
    expect(addToman(1, 2, 3)).toBe(6);
    expect(sumToman([1, 2, 3, 4])).toBe(10);
  });

  it('formats Persian Toman with the unit', () => {
    const formatted = formatToman(150_000);
    expect(formatted).toContain('تومان');
    expect(formatted).toContain('۱۵۰');
  });
});
