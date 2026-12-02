/** One parameterised statement. Never build SQL by string concatenation. */
export interface SqlStatement {
  readonly sql: string;
  readonly params?: readonly unknown[];
}

/**
 * Storage port. Implemented per runtime (D1 for the Worker, PDO for PHP).
 * Repositories live in later phases and depend on this interface only.
 */
export interface DatabasePort {
  query<TResult>(statement: SqlStatement): Promise<readonly TResult[]>;
  /** Runs a statement and resolves with the number of affected rows. */
  execute(statement: SqlStatement): Promise<number>;
  batch(statements: readonly SqlStatement[]): Promise<void>;
  transaction<TResult>(work: (tx: DatabasePort) => Promise<TResult>): Promise<TResult>;
}
