export type User = {
    id: number;
    username: string;
    name: string;
    email: string | null;
    empleado_id: number | null;
    debe_cambiar_password: boolean;
    avatar?: string;
    two_factor_enabled?: boolean;
    two_factor_confirmed_at?: string | null;
    [key: string]: unknown;
};

export type Auth = {
    user: User;
    roles: string[];
    permisos: string[];
    esJefe: boolean;
};

export type Passkey = {
    id: number;
    name: string;
    authenticator: string | null;
    created_at_diff: string;
    last_used_at_diff: string | null;
};

export type TwoFactorConfigContent = {
    title: string;
    description: string;
    buttonText: string;
};
