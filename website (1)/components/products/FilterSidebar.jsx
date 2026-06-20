"use client";

import { useEffect, useState } from "react";
import RangeSlider from "react-range-slider-input";
import "react-range-slider-input/dist/style.css";
import Link from "next/link";

// ── Brand tokens ──────────────────────────────────────────────────────────────
const RED   = "#e43131";
const DARK  = "#181818";
const GRAY1 = "#555";
const GRAY2 = "#888";
const GRAY3 = "#c4c4c4";
const SURF  = "#f7f7f7";
const LINE  = "#ebebeb";
const WHITE = "#fff";

// ── Tiny helpers ──────────────────────────────────────────────────────────────
const S = {
  // Section wrapper
  section: {
    borderBottom: `1px solid ${LINE}`,
  },
  // Section header button
  sectionBtn: (hover) => ({
    width: "100%",
    display: "flex",
    alignItems: "center",
    justifyContent: "space-between",
    padding: "15px 20px",
    background: hover ? SURF : WHITE,
    border: "none",
    cursor: "pointer",
    transition: "background 0.15s",
  }),
  sectionTitle: {
    fontSize: 12,
    fontWeight: 700,
    color: DARK,
    textTransform: "uppercase",
    letterSpacing: "0.08em",
    margin: 0,
    fontFamily: "inherit",
  },
};

// ── Collapsible Section ───────────────────────────────────────────────────────
function Section({ title, children, open: defaultOpen = true }) {
  const [open, setOpen] = useState(defaultOpen);
  const [hover, setHover] = useState(false);

  return (
    <div style={S.section}>
      <button
        type="button"
        style={S.sectionBtn(hover)}
        onClick={() => setOpen((o) => !o)}
        onMouseEnter={() => setHover(true)}
        onMouseLeave={() => setHover(false)}
      >
        <span style={S.sectionTitle}>{title}</span>
        <svg
          width="12" height="12" viewBox="0 0 12 12" fill="none"
          style={{ transition: "transform 0.25s", transform: open ? "rotate(180deg)" : "rotate(0deg)", flexShrink: 0 }}
        >
          <path d="M2 4.5L6 8.5L10 4.5" stroke={GRAY2} strokeWidth="1.5" strokeLinecap="round" strokeLinejoin="round"/>
        </svg>
      </button>

      {open && (
        <div style={{ padding: "2px 20px 18px" }}>
          {children}
        </div>
      )}
    </div>
  );
}

// ── Category row ──────────────────────────────────────────────────────────────
function CatRow({ label, count, active, onClick }) {
  const [hover, setHover] = useState(false);

  return (
    <div
      role="button"
      tabIndex={0}
      onClick={onClick}
      onKeyDown={(e) => e.key === "Enter" && onClick()}
      onMouseEnter={() => setHover(true)}
      onMouseLeave={() => setHover(false)}
      style={{
        display: "flex",
        alignItems: "center",
        gap: 10,
        padding: "9px 10px",
        borderRadius: 8,
        cursor: "pointer",
        background: active ? "#fff1f1" : hover ? SURF : "transparent",
        transition: "background 0.15s",
        margin: "0 -10px",
        width: "calc(100% + 20px)",
        userSelect: "none",
      }}
    >
      {/* Radio dot */}
      <span style={{
        width: 14, height: 14,
        borderRadius: "50%",
        border: `2px solid ${active ? RED : hover ? DARK : GRAY3}`,
        background: active ? RED : WHITE,
        display: "flex", alignItems: "center", justifyContent: "center",
        flexShrink: 0,
        transition: "all 0.15s",
        position: "relative",
      }}>
        {active && (
          <span style={{
            width: 5, height: 5,
            borderRadius: "50%",
            background: WHITE,
            display: "block",
          }} />
        )}
      </span>

      {/* Label */}
      <span style={{
        flex: 1,
        fontSize: 13.5,
        fontWeight: active ? 600 : 400,
        color: active ? RED : hover ? DARK : GRAY1,
        fontFamily: "inherit",
        transition: "color 0.15s",
        overflow: "hidden",
        textOverflow: "ellipsis",
        whiteSpace: "nowrap",
      }}>
        {label}
      </span>

      {/* Count badge */}
      {count !== undefined && (
        <span style={{
          fontSize: 11,
          fontWeight: 500,
          color: active ? RED : GRAY3,
          background: active ? "#fce8e8" : SURF,
          padding: "2px 7px",
          borderRadius: 20,
          flexShrink: 0,
          transition: "all 0.15s",
          fontFamily: "inherit",
        }}>
          {count}
        </span>
      )}
    </div>
  );
}

// ── Active chip ───────────────────────────────────────────────────────────────
function Chip({ label, onRemove }) {
  const [hover, setHover] = useState(false);
  return (
    <span
      style={{
        display: "inline-flex", alignItems: "center", gap: 5,
        background: hover ? RED : DARK,
        color: WHITE,
        borderRadius: 100,
        padding: "4px 10px 4px 10px",
        fontSize: 11.5,
        fontWeight: 500,
        cursor: "pointer",
        transition: "background 0.18s",
        fontFamily: "inherit",
        lineHeight: 1.4,
      }}
      onClick={onRemove}
      onMouseEnter={() => setHover(true)}
      onMouseLeave={() => setHover(false)}
    >
      {label}
      <svg width="8" height="8" viewBox="0 0 8 8" fill="none">
        <path d="M1.5 1.5L6.5 6.5M6.5 1.5L1.5 6.5" stroke="currentColor" strokeWidth="1.4" strokeLinecap="round"/>
      </svg>
    </span>
  );
}

// ── Availability button ───────────────────────────────────────────────────────
function AvailBtn({ label, active, onClick }) {
  const [hover, setHover] = useState(false);
  return (
    <div
      role="button"
      tabIndex={0}
      onClick={onClick}
      onKeyDown={(e) => e.key === "Enter" && onClick()}
      onMouseEnter={() => setHover(true)}
      onMouseLeave={() => setHover(false)}
      style={{
        display: "flex", alignItems: "center", gap: 10,
        padding: "10px 14px",
        border: `1.5px solid ${active ? "#f5c0c0" : hover ? "#d5d5d5" : LINE}`,
        borderRadius: 10,
        background: active ? "#fff4f4" : hover ? SURF : WHITE,
        cursor: "pointer",
        transition: "all 0.18s",
        userSelect: "none",
      }}
    >
      {/* Radio */}
      <span style={{
        width: 16, height: 16,
        borderRadius: "50%",
        border: `2px solid ${active ? RED : hover ? DARK : GRAY3}`,
        background: active ? RED : WHITE,
        flexShrink: 0,
        display: "flex", alignItems: "center", justifyContent: "center",
        transition: "all 0.18s",
      }}>
        {active && (
          <span style={{ width: 5, height: 5, borderRadius: "50%", background: WHITE, display: "block" }} />
        )}
      </span>

      <span style={{
        flex: 1,
        fontSize: 13.5,
        fontWeight: active ? 600 : 400,
        color: active ? DARK : hover ? DARK : GRAY1,
        fontFamily: "inherit",
        transition: "color 0.15s",
      }}>
        {label}
      </span>

      {active && (
        <svg width="14" height="14" viewBox="0 0 14 14" fill="none">
          <path d="M3 7L5.5 9.5L11 4" stroke={RED} strokeWidth="1.8" strokeLinecap="round" strokeLinejoin="round"/>
        </svg>
      )}
    </div>
  );
}

// ── Main component ────────────────────────────────────────────────────────────
export default function FilterSidebar({ allProps }) {
  const {
    price, setPrice,
    availability, setAvailability,
    clearFilter,
    category, setCategory,
    allCategories, subCategories,
    parentCategory, isSubCategory,
  } = allProps;

  const DEFAULT_PRICE = [0, 2000];
  const [minInput, setMinInput] = useState(price[0]);
  const [maxInput, setMaxInput] = useState(price[1]);

  const commitPrice = () => {
    const min = Math.min(minInput, maxInput);
    const max = Math.max(minInput, maxInput);
    setPrice([min, max]);
  };

  useEffect(() => {
    setMinInput(price[0]);
    setMaxInput(price[1]);
  }, [price]);

  const handleResetAll = () => {
    clearFilter();
    setMinInput(DEFAULT_PRICE[0]);
    setMaxInput(DEFAULT_PRICE[1]);
  };

  // Build chips
  const chips = [];
  const catPool = [...(allCategories || []), ...(subCategories || [])];
  if (category && category !== "all" && category !== "All") {
    const name = catPool.find((c) => c.slug === category)?.name || category;
    chips.push({ key: "cat", label: name, onRemove: () => setCategory("all") });
  }
  if (price[0] !== DEFAULT_PRICE[0] || price[1] !== DEFAULT_PRICE[1]) {
    chips.push({
      key: "price",
      label: `$${price[0]} – $${price[1]}`,
      onRemove: () => { setPrice(DEFAULT_PRICE); setMinInput(0); setMaxInput(2000); },
    });
  }
  if (availability && availability !== "all" && availability !== "All") {
    chips.push({
      key: "avail",
      label: availability === "1" ? "In Stock" : "Out of Stock",
      onRemove: () => setAvailability("All"),
    });
  }

  const displayCats = isSubCategory ? subCategories : allCategories;

  const availOpts = [
    { label: "All Items",     value: "all" },
    { label: "In Stock",      value: "1"   },
    { label: "Out of Stock",  value: "0"   },
  ];

  // Shared input style
  const inputStyle = {
    flex: 1,
    minWidth: 0,
    padding: "8px 10px",
    border: `1.5px solid ${LINE}`,
    borderRadius: 8,
    fontSize: 13,
    fontWeight: 600,
    color: DARK,
    background: SURF,
    outline: "none",
    fontFamily: "inherit",
    WebkitAppearance: "none",
    MozAppearance: "textfield",
  };

  return (
    <div style={{
      background: WHITE,
      border: `1px solid ${LINE}`,
      borderRadius: 14,
      overflow: "hidden",
      fontFamily: "'Kumbh Sans', 'Inter', sans-serif",
    }}>

      {/* ── Header ──────────────────────────────────────────────────────── */}
      <div style={{
        display: "flex", alignItems: "center", justifyContent: "space-between",
        padding: "16px 20px",
        borderBottom: `1px solid ${LINE}`,
        background: SURF,
      }}>
        <div style={{ display: "flex", alignItems: "center", gap: 9 }}>
          <svg width="16" height="16" viewBox="0 0 16 16" fill="none">
            <path d="M2 4h12M4 8h8M6 12h4" stroke={DARK} strokeWidth="1.6" strokeLinecap="round"/>
          </svg>
          <span style={{ fontSize: 13, fontWeight: 700, color: DARK, textTransform: "uppercase", letterSpacing: "0.07em" }}>
            Filters
          </span>
          {chips.length > 0 && (
            <span style={{
              width: 19, height: 19,
              borderRadius: "50%",
              background: RED,
              color: WHITE,
              fontSize: 11,
              fontWeight: 700,
              display: "flex", alignItems: "center", justifyContent: "center",
            }}>
              {chips.length}
            </span>
          )}
        </div>

        {chips.length > 0 && (
          <button
            type="button"
            onClick={handleResetAll}
            style={{
              background: "none", border: "none",
              fontSize: 12, fontWeight: 600,
              color: RED, cursor: "pointer",
              textDecoration: "underline",
              textUnderlineOffset: 2,
              fontFamily: "inherit",
              padding: 0,
            }}
          >
            Reset all
          </button>
        )}
      </div>

      {/* ── Back link ───────────────────────────────────────────────────── */}
      {isSubCategory && parentCategory && (
        <Link href={`/shop?category=${parentCategory.slug}`} style={{
          display: "flex", alignItems: "center", gap: 6,
          padding: "11px 20px",
          fontSize: 13, fontWeight: 500, color: GRAY1,
          textDecoration: "none",
          borderBottom: `1px solid ${LINE}`,
          transition: "color 0.2s",
        }}>
          <svg width="12" height="12" viewBox="0 0 12 12" fill="none">
            <path d="M8 2L3 6L8 10" stroke="currentColor" strokeWidth="1.5" strokeLinecap="round" strokeLinejoin="round"/>
          </svg>
          Back to {parentCategory.name}
        </Link>
      )}

      {/* ── Active chips ─────────────────────────────────────────────────── */}
      {chips.length > 0 && (
        <div style={{
          padding: "12px 20px",
          background: "#fff9f9",
          borderBottom: `1px solid #fce4e4`,
        }}>
          <div style={{ display: "flex", alignItems: "center", justifyContent: "space-between", marginBottom: 8 }}>
            <span style={{ fontSize: 11, fontWeight: 700, color: RED, textTransform: "uppercase", letterSpacing: "0.07em" }}>
              Active filters
            </span>
            <button
              type="button"
              onClick={handleResetAll}
              style={{
                background: "none", border: "none",
                fontSize: 11, color: GRAY2, cursor: "pointer",
                textDecoration: "underline", textUnderlineOffset: 2,
                fontFamily: "inherit", padding: 0,
              }}
            >
              Clear all
            </button>
          </div>
          <div style={{ display: "flex", flexWrap: "wrap", gap: 6 }}>
            {chips.map((c) => <Chip key={c.key} label={c.label} onRemove={c.onRemove} />)}
          </div>
        </div>
      )}

      {/* ── Categories ──────────────────────────────────────────────────── */}
      <Section title="Category" open={true}>
        <div style={{ display: "flex", flexDirection: "column", gap: 1 }}>
          <CatRow
            label="All Products"
            active={!category || category === "all" || category === "All"}
            onClick={() => setCategory("all")}
          />
          {displayCats?.map((cat) => (
            <CatRow
              key={cat.id}
              label={cat.name}
              count={cat.products_count}
              active={category === cat.slug}
              onClick={() => setCategory(cat.slug)}
            />
          ))}
          {!displayCats?.length && (
            <p style={{ fontSize: 13, color: GRAY3, margin: "6px 0 0" }}>No categories available.</p>
          )}
        </div>
      </Section>

      {/* ── Price Range ──────────────────────────────────────────────────── */}
      <Section title="Price Range" open={true}>
        {/* Inputs */}
        <div style={{ display: "flex", alignItems: "center", gap: 8, marginBottom: 16 }}>
          <div style={{ flex: 1, minWidth: 0 }}>
            <div style={{ fontSize: 10, fontWeight: 600, color: GRAY2, textTransform: "uppercase", letterSpacing: "0.06em", marginBottom: 5 }}>
              Min
            </div>
            <div style={{ position: "relative" }}>
              <span style={{ position: "absolute", left: 10, top: "50%", transform: "translateY(-50%)", fontSize: 12, color: GRAY2, userSelect: "none" }}>$</span>
              <input
                type="number"
                value={minInput}
                onChange={(e) => setMinInput(parseInt(e.target.value) || 0)}
                onBlur={commitPrice}
                style={{ ...inputStyle, paddingLeft: 22 }}
              />
            </div>
          </div>
          <div style={{ width: 16, height: 1.5, background: GRAY3, flexShrink: 0, marginTop: 18 }} />
          <div style={{ flex: 1, minWidth: 0 }}>
            <div style={{ fontSize: 10, fontWeight: 600, color: GRAY2, textTransform: "uppercase", letterSpacing: "0.06em", marginBottom: 5 }}>
              Max
            </div>
            <div style={{ position: "relative" }}>
              <span style={{ position: "absolute", left: 10, top: "50%", transform: "translateY(-50%)", fontSize: 12, color: GRAY2, userSelect: "none" }}>$</span>
              <input
                type="number"
                value={maxInput}
                onChange={(e) => setMaxInput(parseInt(e.target.value) || 0)}
                onBlur={commitPrice}
                style={{ ...inputStyle, paddingLeft: 22 }}
              />
            </div>
          </div>
        </div>

        {/* Slider */}
        <div style={{ padding: "0 2px", marginBottom: 8 }}>
          <RangeSlider
            min={0} max={2000} step={10}
            value={[minInput, maxInput]}
            onInput={(val) => { setMinInput(val[0]); setMaxInput(val[1]); setPrice(val); }}
          />
        </div>
        <div style={{ display: "flex", justifyContent: "space-between", fontSize: 11, color: GRAY3, marginTop: 6 }}>
          <span>$0</span>
          <span>$2,000</span>
        </div>
      </Section>

      {/* ── Availability ─────────────────────────────────────────────────── */}
      <Section title="Availability" open={true}>
        <div style={{ display: "flex", flexDirection: "column", gap: 7 }}>
          {availOpts.map((opt) => {
            const isActive = availability === opt.value ||
              (opt.value === "all" && (!availability || availability === "All"));
            return (
              <AvailBtn
                key={opt.value}
                label={opt.label}
                active={isActive}
                onClick={() => setAvailability(opt.value)}
              />
            );
          })}
        </div>
      </Section>

      {/* ── Clear all ────────────────────────────────────────────────────── */}
      {chips.length > 0 && (
        <div style={{ padding: "14px 20px 18px", borderTop: `1px solid ${LINE}` }}>
          <ClearBtn onClick={handleResetAll} />
        </div>
      )}
    </div>
  );
}

function ClearBtn({ onClick }) {
  const [hover, setHover] = useState(false);
  return (
    <button
      type="button"
      onClick={onClick}
      onMouseEnter={() => setHover(true)}
      onMouseLeave={() => setHover(false)}
      style={{
        width: "100%",
        display: "flex", alignItems: "center", justifyContent: "center", gap: 7,
        padding: "10px 14px",
        border: `1.5px solid ${hover ? RED : LINE}`,
        borderRadius: 9,
        background: hover ? "#fff4f4" : WHITE,
        fontSize: 13,
        fontWeight: 600,
        color: hover ? RED : GRAY1,
        cursor: "pointer",
        transition: "all 0.2s",
        fontFamily: "inherit",
      }}
    >
      <svg width="12" height="12" viewBox="0 0 12 12" fill="none">
        <path d="M1.5 1.5L10.5 10.5M10.5 1.5L1.5 10.5" stroke="currentColor" strokeWidth="1.5" strokeLinecap="round"/>
      </svg>
      Clear All Filters
    </button>
  );
}