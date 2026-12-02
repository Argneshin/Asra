export const ADMIN_ROLES = ['owner', 'admin', 'support'] as const;

export type AdminRole = (typeof ADMIN_ROLES)[number];

export interface Admin {
  readonly telegramId: number;
  readonly role: AdminRole;
  readonly createdAt: string;
}

const ROLE_RANK: Readonly<Record<AdminRole, number>> = {
  owner: 3,
  admin: 2,
  support: 1,
};

/** True when `role` is at least as privileged as `required`. */
export function roleSatisfies(role: AdminRole, required: AdminRole): boolean {
  return ROLE_RANK[role] >= ROLE_RANK[required];
}

export function isOwner(role: AdminRole): boolean {
  return role === 'owner';
}
