/** Injected time source so tests never depend on the wall clock. */
export interface ClockPort {
  now(): Date;
  nowSeconds(): number;
}

export const systemClock: ClockPort = {
  now: () => new Date(),
  nowSeconds: () => Math.floor(Date.now() / 1000),
};
