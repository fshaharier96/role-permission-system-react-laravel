import { useEffect, useState } from "react";
import "./App.css";
const API = import.meta.env.VITE_API_URL || "http://127.0.0.1:8000/api";
async function api(path, opts = {}) {
  const token = localStorage.getItem("token");
  const r = await fetch(API + path, {
    ...opts,
    headers: {
      "Content-Type": "application/json",
      ...(token ? { Authorization: `Bearer ${token}` } : {}),
    },
  });
  const d = await r.json();
  if (!r.ok) throw Error(d.message || "Request failed");
  return d;
}
export default function App() {
  const [user, setUser] = useState(null),
    [roles, setRoles] = useState([]),
    [login, setLogin] = useState(true),
    [form, setForm] = useState({
      email: "admin@example.com",
      password: "password",
      name: "",
    }),
    [error, setError] = useState("");
  useEffect(() => {
    if (localStorage.getItem("token"))
      api("/me")
        .then(setUser)
        .catch(() => localStorage.removeItem("token"));
  }, []);
  useEffect(() => {
    if (user)
      api("/roles")
        .then(setRoles)
        .catch((e) => setError(e.message));
  }, [user]);
  async function submit(e) {
    e.preventDefault();
    try {
      const d = await api(login ? "/login" : "/register", {
        method: "POST",
        body: JSON.stringify(form),
      });
      localStorage.setItem("token", d.token);
      setUser(d.user);
    } catch (e) {
      setError(e.message);
    }
  }
  if (!user)
    return (
      <main className="auth">
        <div className="card">
          <div className="eyebrow">ACCESS CONTROL</div>
          <h1>{login ? "Welcome back" : "Create account"}</h1>
          <p className="muted">
            Secure workspace administration with role-based access.
          </p>
          <form onSubmit={submit}>
            {!login && (
              <input
                placeholder="Full name"
                value={form.name}
                onChange={(e) => setForm({ ...form, name: e.target.value })}
              />
            )}
            <input
              type="email"
              placeholder="Email"
              value={form.email}
              onChange={(e) => setForm({ ...form, email: e.target.value })}
            />
            <input
              type="password"
              placeholder="Password"
              value={form.password}
              onChange={(e) => setForm({ ...form, password: e.target.value })}
            />
            {error && <div className="error">{error}</div>}
            <button>{login ? "Sign in" : "Register"}</button>
          </form>
          <button className="link" onClick={() => setLogin(!login)}>
            {login
              ? "Need an account? Register"
              : "Already registered? Sign in"}
          </button>
        </div>
      </main>
    );
  return (
    <main className="app">
      <header>
        <div>
          <div className="eyebrow">CONTROL CENTER</div>
          <h1>Good morning, {user.name.split(" ")[0]}</h1>
        </div>
        <button
          className="secondary"
          onClick={() => {
            localStorage.removeItem("token");
            setUser(null);
          }}
        >
          Sign out
        </button>
      </header>
      <section className="grid">
        <div className="panel">
          <h2>Your access</h2>
          <p className="muted">Permissions inherited from assigned roles.</p>
          {user.roles?.map((r) => (
            <div className="role" key={r.id}>
              <b>{r.label}</b>
              <span>{r.permissions.map((p) => p.label).join(" · ")}</span>
            </div>
          ))}
        </div>
        <div className="panel">
          <h2>Role directory</h2>
          <p className="muted">Live roles configured in your workspace.</p>
          {roles.map((r) => (
            <div className="role" key={r.id}>
              <b>{r.label}</b>
              <span>{r.permissions.length} permissions</span>
            </div>
          ))}
        </div>
      </section>
    </main>
  );
}
