import React from "react";

const defaultFilters = {
    q: "",
    state_id: "",
    district_id: "",
    service_category_id: "",
    service_id: "",
    sort: "latest",
};

const popularCities = [
    "Mumbai",
    "Delhi",
    "Bangalore",
    "Hyderabad",
    "Ahmedabad",
    "Chennai",
    "Kolkata",
    "Surat",
    "Pune",
];

// The JSON data endpoint is kept separate from the page URL (/search) so that
// browsers/CDNs never cache a JSON response under the same address a visitor
// might land on directly (which previously caused raw JSON to render instead
// of the page). All AJAX calls are rewritten to hit /search/results instead.
function toResultsEndpoint(url) {
    try {
        const parsed = new URL(url, window.location.origin);
        parsed.pathname = "/search/results";
        return `${parsed.pathname}${parsed.search}`;
    } catch (e) {
        return url;
    }
}

function normalizeFilters(filters = {}) {
    return {
        ...defaultFilters,
        ...filters,
        q: filters?.q ?? "",
        state_id: filters?.state_id ?? "",
        district_id: filters?.district_id ?? "",
        service_category_id: filters?.service_category_id ?? "",
        service_id: filters?.service_id ?? "",
        sort: filters?.sort ?? "latest",
    };
}

function SearchPageSkeleton() {
    return (
        <div style={styles.skeletonWrap}>
            {Array.from({ length: 3 }).map((_, index) => (
                <div key={index} style={styles.resultCardSkeleton}>
                    <div
                        style={{
                            ...styles.skeletonBlock,
                            width: 220,
                            minHeight: 170,
                            borderRadius: 14,
                        }}
                    />
                    <div style={styles.resultCardSkeletonBody}>
                        <div
                            style={{
                                ...styles.skeletonBlock,
                                width: "82%",
                                height: 22,
                                borderRadius: 8,
                            }}
                        />
                        <div
                            style={{
                                ...styles.skeletonBlock,
                                width: "96%",
                                height: 14,
                                borderRadius: 8,
                            }}
                        />
                        <div
                            style={{
                                ...styles.skeletonBlock,
                                width: "74%",
                                height: 14,
                                borderRadius: 8,
                            }}
                        />
                        <div
                            style={{
                                ...styles.skeletonBlock,
                                width: 190,
                                height: 12,
                                borderRadius: 8,
                            }}
                        />
                    </div>
                </div>
            ))}
        </div>
    );
}

function ResultCard({ ad }) {
    const waNumber = (ad.whatsapp_number ?? "").replace(/\D/g, "");
    const waLink = waNumber ? `https://wa.me/${waNumber}` : null;
    const gallery = (ad.image_urls ?? []).slice(0, 2);
    const firstImage =
        gallery[0]?.thumbnail_url || gallery[0]?.url || ad.cover_image_url;
    const secondImage = gallery[1]?.thumbnail_url || gallery[1]?.url;
    const tags = [
        ad.age ? `${ad.age} y` : null,
        ad.ad_type ? String(ad.ad_type) : null,
        ...(ad.services ?? []),
    ]
        .filter(Boolean)
        .slice(0, 5);

    return (
        <article className="ww-result-card" style={styles.resultCard}>
            <a
                href={ad.url}
                className="ww-result-gallery"
                style={styles.resultImageLink}
            >
                {firstImage ? (
                    <img
                        src={firstImage}
                        alt={ad.title}
                        loading="lazy"
                        style={styles.resultImage}
                    />
                ) : (
                    <div style={styles.resultImageFallback}>No image</div>
                )}
                {secondImage ? (
                    <img
                        className="ww-mobile-only"
                        src={secondImage}
                        alt={ad.title}
                        loading="lazy"
                        style={styles.resultImage}
                    />
                ) : null}
                {ad.is_promoted ? (
                    <div style={styles.superTag}>SUPER TURBO</div>
                ) : null}
            </a>

            <div style={styles.resultBody}>
                <div style={styles.ribbon}>★</div>
                <a href={ad.url} style={styles.resultTitle}>
                    {String(ad.title)}
                </a>
                <p style={styles.resultDesc}>
                    {String(ad.description || "No description available.")}
                </p>

                {tags.length ? (
                    <div style={styles.tagRow}>
                        {tags.map((tag, idx) => (
                            <span key={idx} style={styles.tag}>
                                {String(tag)}
                            </span>
                        ))}
                    </div>
                ) : null}

                <div style={styles.resultFooter}>
                    <div style={styles.resultMetaLine}>
                        {ad.gender ? (
                            <span>{capitalize(String(ad.gender))}</span>
                        ) : null}
                        {ad.location_label ? (
                            <span>| {String(ad.location_label)}</span>
                        ) : null}
                    </div>

                    <div style={styles.resultActions}>
                        <a href={ad.url} style={styles.iconBtn} title="View ad">
                            ⌁
                        </a>
                        {waLink ? (
                            <a
                                href={waLink}
                                target="_blank"
                                rel="noreferrer"
                                style={{
                                    ...styles.iconBtn,
                                    ...styles.whatsBtn,
                                }}
                                title="WhatsApp"
                            >
                                ☏
                            </a>
                        ) : null}
                    </div>
                </div>
            </div>
        </article>
    );
}

function EmptyState() {
    return (
        <div style={styles.emptyState}>
            <h3 style={styles.emptyTitle}>No ads found</h3>
            <p style={styles.emptyText}>
                Try changing your keyword, location, or category filters.
            </p>
        </div>
    );
}

export default function SearchPage(props) {
    const initialFilters = React.useMemo(
        () => normalizeFilters(props.filters),
        [props.filters],
    );
    const [filters, setFilters] = React.useState(initialFilters);
    const [mode, setMode] = React.useState(props.mode ?? "discover");
    const [discoverAds] = React.useState(props.discover_ads ?? []);
    const [results, setResults] = React.useState(
        props.results ?? emptyResults(),
    );
    const [loading, setLoading] = React.useState(false);
    const [loadingMore, setLoadingMore] = React.useState(false);
    const [error, setError] = React.useState("");
    const [activePanel, setActivePanel] = React.useState(null);
    const abortRef = React.useRef(null);
    const debounceRef = React.useRef(null);
    const sentinelRef = React.useRef(null);

    const states = props.states ?? [];
    const serviceCategories = props.service_categories ?? [];

    const selectedState = React.useMemo(
        () =>
            states.find(
                (state) => String(state.id) === String(filters.state_id),
            ),
        [states, filters.state_id],
    );

    const districts = selectedState?.districts ?? [];
    const selectedCategory = React.useMemo(
        () =>
            serviceCategories.find(
                (category) =>
                    String(category.id) === String(filters.service_category_id),
            ),
        [serviceCategories, filters.service_category_id],
    );
    const services = selectedCategory?.services ?? [];
    const cards = mode === "discover" ? discoverAds : (results.data ?? []);

    const performSearch = React.useCallback(
        (nextFilters, append = false, pageUrl = null) => {
            if (abortRef.current) abortRef.current.abort();

            const controller = new AbortController();
            abortRef.current = controller;
            const normalized = normalizeFilters(nextFilters);
            const params = new URLSearchParams();

            Object.entries(normalized).forEach(([key, value]) => {
                if (value !== "" && value !== null && value !== undefined)
                    params.set(key, value);
            });

            const query = params.toString();
            const displayUrl = query ? `/search?${query}` : "/search";
            const target = pageUrl
                ? toResultsEndpoint(pageUrl)
                : query
                  ? `/search/results?${query}`
                  : "/search/results";

            append ? setLoadingMore(true) : setLoading(true);
            setError("");

            fetch(target, {
                headers: {
                    Accept: "application/json",
                    "X-Requested-With": "XMLHttpRequest",
                },
                signal: controller.signal,
            })
                .then(async (response) => {
                    if (!response.ok)
                        throw new Error("Unable to load ads right now.");
                    return response.json();
                })
                .then((payload) => {
                    setMode(payload.mode ?? (query ? "results" : "discover"));
                    setResults((current) =>
                        append
                            ? {
                                  ...(payload.results ?? emptyResults()),
                                  data: [
                                      ...(current?.data ?? []),
                                      ...(payload.results?.data ?? []),
                                  ],
                              }
                            : (payload.results ?? emptyResults()),
                    );

                    if (!append)
                        window.history.replaceState({}, "", displayUrl);
                })
                .catch((fetchError) => {
                    if (fetchError.name !== "AbortError")
                        setError(
                            fetchError.message ||
                                "Unable to load ads right now.",
                        );
                })
                .finally(() => {
                    setLoading(false);
                    setLoadingMore(false);
                });
        },
        [],
    );

    React.useEffect(
        () => () => {
            if (abortRef.current) abortRef.current.abort();
            if (debounceRef.current) window.clearTimeout(debounceRef.current);
        },
        [],
    );

    React.useEffect(() => {
        if (debounceRef.current) window.clearTimeout(debounceRef.current);
        debounceRef.current = window.setTimeout(
            () => performSearch(filters),
            300,
        );
        return () =>
            debounceRef.current && window.clearTimeout(debounceRef.current);
    }, [
        filters.q,
        filters.sort,
        filters.state_id,
        filters.district_id,
        filters.service_category_id,
        filters.service_id,
        performSearch,
    ]);

    React.useEffect(() => {
        if (
            mode !== "results" ||
            !results?.next_page_url ||
            loading ||
            loadingMore
        )
            return;
        const node = sentinelRef.current;
        if (!node) return;

        const observer = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (
                        entry.isIntersecting &&
                        !loadingMore &&
                        results?.next_page_url
                    ) {
                        performSearch(filters, true, results.next_page_url);
                    }
                });
            },
            { rootMargin: "240px 0px" },
        );

        observer.observe(node);
        return () => observer.disconnect();
    }, [
        mode,
        results?.next_page_url,
        loading,
        loadingMore,
        filters,
        performSearch,
    ]);

    const updateFilter = (key, value) => {
        setFilters((current) => {
            const next = { ...current, [key]: value };
            if (key === "state_id") next.district_id = "";
            if (key === "service_category_id") next.service_id = "";
            return next;
        });
    };

    const submitSearch = (event) => {
        event?.preventDefault();
        if (debounceRef.current) window.clearTimeout(debounceRef.current);
        performSearch(filters);
        setActivePanel(null);
    };

    const clearFilters = () => {
        setFilters(defaultFilters);
        performSearch(defaultFilters);
        setActivePanel(null);
    };

    const quickPickState = (stateId) => {
        const nextFilters = {
            ...filters,
            state_id: String(stateId),
            district_id: "",
        };
        setFilters(nextFilters);
        performSearch(nextFilters);
        setActivePanel(null);
    };

    return (
        <div style={styles.page}>
            <section style={styles.searchHero}>
                <form
                    onSubmit={submitSearch}
                    className="ww-search-bar"
                    style={styles.searchBarWrap}
                >
                    <button
                        type="button"
                        className="ww-mobile-filter"
                        style={styles.mobileFilterBtn}
                        onClick={() => setActivePanel("filter")}
                    >
                        ☷
                    </button>
                    <button
                        type="button"
                        className="ww-fake-input"
                        style={styles.fakeInputBtn}
                        onClick={() => setActivePanel("search")}
                    >
                        <span>{String(filters.q || "Looking for?")}</span>
                        <span style={styles.fakeDivider} />
                        <span>{String(selectedState?.name || "Where?")}</span>
                    </button>
                    <button
                        type="submit"
                        className="ww-search-btn"
                        style={styles.searchBtn}
                    >
                        SEARCH
                    </button>
                    <button
                        type="button"
                        className="ww-desktop-filter"
                        style={styles.filterBtn}
                        onClick={() => setActivePanel("filter")}
                    >
                        ☷ Filters
                    </button>
                </form>

                <div className="ww-city-pills" style={styles.cityPills}>
                    {states.slice(0, 9).map((state, index) => (
                        <button
                            key={state.id}
                            type="button"
                            onClick={() => quickPickState(state.id)}
                            style={styles.cityPill}
                        >
                            {popularCities[index] || state.name}
                        </button>
                    ))}
                </div>
            </section>

            <div style={styles.pageLabel}>Escort Service</div>
            {error ? <div style={styles.errorBox}>{error}</div> : null}

            <div className="search-main-layout" style={styles.mainLayout}>
                <section>
                    {loading ? (
                        <SearchPageSkeleton />
                    ) : cards.length ? (
                        <div style={styles.resultsList}>
                            {cards.map((ad) => (
                                <ResultCard key={ad.id} ad={ad} />
                            ))}
                        </div>
                    ) : (
                        <EmptyState />
                    )}

                    {mode === "results" && cards.length ? (
                        <>
                            <div
                                ref={sentinelRef}
                                style={styles.loadSentinel}
                            />
                            {loadingMore ? (
                                <div style={styles.loadingMore}>
                                    Loading more ads…
                                </div>
                            ) : null}
                        </>
                    ) : null}
                </section>

                <aside style={styles.sidebarCard}>
                    <div style={styles.sidebarTitle}>ADS IN INDIA</div>
                    <div style={styles.sidebarList}>
                        {states.slice(0, 12).map((state) => (
                            <button
                                key={state.id}
                                type="button"
                                onClick={() => quickPickState(state.id)}
                                style={{
                                    ...styles.sidebarItem,
                                    ...(String(filters.state_id) ===
                                    String(state.id)
                                        ? styles.sidebarItemActive
                                        : {}),
                                }}
                            >
                                {state.name} Escort
                            </button>
                        ))}
                    </div>
                    {states.length > 12 ? (
                        <div style={styles.seeMore}>+ see more</div>
                    ) : null}
                </aside>
            </div>

            {activePanel === "search" ? (
                <div
                    className="ww-modal-backdrop"
                    style={styles.modalBackdrop}
                    onClick={() => setActivePanel(null)}
                >
                    <form
                        className="ww-modal-card ww-search-modal"
                        style={styles.modalCard}
                        onSubmit={submitSearch}
                        onClick={(event) => event.stopPropagation()}
                    >
                        <div style={styles.modalHead}>
                            <button
                                type="button"
                                style={styles.closeBtn}
                                onClick={() => setActivePanel(null)}
                            >
                                ×
                            </button>
                            <strong>Search</strong>
                            <span />
                        </div>
                        <div style={styles.modalBody}>
                            <label style={styles.modalInputWrap}>
                                <span style={styles.inputIcon}>⌕</span>
                                <input
                                    style={styles.modalInput}
                                    value={filters.q}
                                    onChange={(event) =>
                                        updateFilter("q", event.target.value)
                                    }
                                    placeholder="Looking for?"
                                    autoFocus
                                />
                            </label>
                            <label style={styles.modalInputWrap}>
                                <span style={styles.inputIcon}>⌖</span>
                                <select
                                    style={styles.modalSelect}
                                    value={filters.state_id}
                                    onChange={(event) =>
                                        updateFilter(
                                            "state_id",
                                            event.target.value,
                                        )
                                    }
                                >
                                    <option value="">Where?</option>
                                    {states.map((state) => (
                                        <option key={state.id} value={state.id}>
                                            {state.name}
                                        </option>
                                    ))}
                                </select>
                            </label>
                            <div style={styles.modalCityGrid}>
                                {states.slice(0, 9).map((state, index) => (
                                    <button
                                        key={state.id}
                                        type="button"
                                        style={styles.modalCityPill}
                                        onClick={() => quickPickState(state.id)}
                                    >
                                        {popularCities[index] || state.name}
                                    </button>
                                ))}
                            </div>
                        </div>
                        <div style={styles.modalFoot}>
                            <button
                                type="button"
                                style={styles.resetBtn}
                                onClick={clearFilters}
                            >
                                Reset
                            </button>
                            <button type="submit" style={styles.modalSearchBtn}>
                                ⌕ SEARCH
                            </button>
                        </div>
                    </form>
                </div>
            ) : null}

            {activePanel === "filter" ? (
                <div
                    className="ww-modal-backdrop"
                    style={styles.modalBackdrop}
                    onClick={() => setActivePanel(null)}
                >
                    <form
                        className="ww-modal-card ww-filter-modal"
                        style={styles.modalCard}
                        onSubmit={submitSearch}
                        onClick={(event) => event.stopPropagation()}
                    >
                        <div style={styles.modalHead}>
                            <button
                                type="button"
                                style={styles.closeBtn}
                                onClick={() => setActivePanel(null)}
                            >
                                ×
                            </button>
                            <strong>Filters</strong>
                            <span />
                        </div>
                        <div style={styles.modalBody}>
                            <div style={styles.filterSection}>
                                <h3 style={styles.filterTitle}>Gender</h3>
                                <div style={styles.checkGrid}>
                                    {[
                                        "Female",
                                        "Male",
                                        "Transsexual Escorts",
                                    ].map((label) => (
                                        <label
                                            key={label}
                                            style={styles.checkLabel}
                                        >
                                            <span>{label}</span>
                                            <input
                                                type="checkbox"
                                                style={styles.checkBox}
                                            />
                                        </label>
                                    ))}
                                </div>
                            </div>
                            <div style={styles.filterSection}>
                                <h3 style={styles.filterTitle}>Age</h3>
                                <div style={styles.ageRow}>
                                    <input
                                        style={styles.modalInput}
                                        placeholder="From"
                                    />
                                    <input
                                        style={styles.modalInput}
                                        placeholder="To"
                                    />
                                </div>
                                <p style={styles.helpText}>
                                    The minimum age is 18 years and the maximum
                                    is 99 years
                                </p>
                            </div>
                            <div style={styles.filterSection}>
                                <h3 style={styles.filterTitle}>Location</h3>
                                <div style={styles.filterGrid}>
                                    <select
                                        style={styles.modalSelect}
                                        value={filters.state_id}
                                        onChange={(event) =>
                                            updateFilter(
                                                "state_id",
                                                event.target.value,
                                            )
                                        }
                                    >
                                        <option value="">All states</option>
                                        {states.map((state) => (
                                            <option
                                                key={state.id}
                                                value={state.id}
                                            >
                                                {state.name}
                                            </option>
                                        ))}
                                    </select>
                                    <select
                                        style={styles.modalSelect}
                                        value={filters.district_id}
                                        onChange={(event) =>
                                            updateFilter(
                                                "district_id",
                                                event.target.value,
                                            )
                                        }
                                        disabled={!districts.length}
                                    >
                                        <option value="">All districts</option>
                                        {districts.map((district) => (
                                            <option
                                                key={district.id}
                                                value={district.id}
                                            >
                                                {district.name}
                                            </option>
                                        ))}
                                    </select>
                                </div>
                            </div>
                            <div style={styles.filterSection}>
                                <h3 style={styles.filterTitle}>Services</h3>
                                <div style={styles.filterGrid}>
                                    <select
                                        style={styles.modalSelect}
                                        value={filters.service_category_id}
                                        onChange={(event) =>
                                            updateFilter(
                                                "service_category_id",
                                                event.target.value,
                                            )
                                        }
                                    >
                                        <option value="">All categories</option>
                                        {serviceCategories.map((category) => (
                                            <option
                                                key={category.id}
                                                value={category.id}
                                            >
                                                {category.name}
                                            </option>
                                        ))}
                                    </select>
                                    <select
                                        style={styles.modalSelect}
                                        value={filters.service_id}
                                        onChange={(event) =>
                                            updateFilter(
                                                "service_id",
                                                event.target.value,
                                            )
                                        }
                                        disabled={!services.length}
                                    >
                                        <option value="">All services</option>
                                        {services.map((service) => (
                                            <option
                                                key={service.id}
                                                value={service.id}
                                            >
                                                {service.name}
                                            </option>
                                        ))}
                                    </select>
                                    <select
                                        style={styles.modalSelect}
                                        value={filters.sort}
                                        onChange={(event) =>
                                            updateFilter(
                                                "sort",
                                                event.target.value,
                                            )
                                        }
                                    >
                                        <option value="latest">Latest</option>
                                        <option value="promoted">
                                            Featured first
                                        </option>
                                        <option value="most_viewed">
                                            Most viewed
                                        </option>
                                    </select>
                                </div>
                            </div>
                            <div style={styles.filterSection}>
                                <h3 style={styles.filterTitle}>Nationality</h3>
                                <label style={styles.checkLabel}>
                                    <span>Indian</span>
                                    <input
                                        type="checkbox"
                                        style={styles.checkBox}
                                    />
                                </label>
                            </div>
                        </div>
                        <div style={styles.modalFoot}>
                            <button
                                type="button"
                                style={styles.resetBtn}
                                onClick={clearFilters}
                            >
                                Reset
                            </button>
                            <button type="submit" style={styles.modalSearchBtn}>
                                SEARCH
                            </button>
                        </div>
                    </form>
                </div>
            ) : null}
        </div>
    );
}

function emptyResults() {
    return {
        data: [],
        current_page: 1,
        last_page: 1,
        per_page: 0,
        total: 0,
        from: null,
        to: null,
        next_page_url: null,
        prev_page_url: null,
    };
}

function capitalize(value) {
    return value ? value.charAt(0).toUpperCase() + value.slice(1) : "";
}

const shimmer = {
    background: "linear-gradient(90deg, #f4f4f8 25%, #ececf3 37%, #f4f4f8 63%)",
    backgroundSize: "400% 100%",
    animation: "Deep Escorts-shimmer 1.4s ease infinite",
};

const styles = {
    page: { maxWidth: 1480, margin: "0 auto", padding: "18px 16px 34px" },
    topRow: {
        display: "flex",
        alignItems: "center",
        justifyContent: "space-between",
        gap: 16,
        marginBottom: 24,
    },
    brand: {
        textDecoration: "none",
        color: "#16045f",
        fontSize: 28,
        fontWeight: 800,
        letterSpacing: "1px",
    },
    brandAccent: { color: "#3d1fbd" },
    topNav: { display: "flex", alignItems: "center", gap: 26 },
    navLink: {
        textDecoration: "none",
        color: "#16045f",
        fontWeight: 900,
        fontSize: 15,
    },
    ctaBtn: {
        textDecoration: "none",
        background: "#3d1fbd",
        color: "#fff",
        borderRadius: 8,
        padding: "13px 20px",
        fontWeight: 900,
        fontSize: 14,
    },
    searchHero: {
        display: "grid",
        justifyItems: "center",
        gap: 16,
        marginBottom: 16,
    },
    searchBarWrap: {
        display: "grid",
        gridTemplateColumns: "1fr auto auto",
        alignItems: "center",
        gap: 14,
        width: "min(790px, 100%)",
        margin: "0 auto",
    },
    fakeInputBtn: {
        border: "none",
        background: "#f1f4f8",
        borderRadius: 999,
        height: 58,
        padding: "0 34px",
        display: "grid",
        gridTemplateColumns: "1fr 1px 1fr",
        alignItems: "center",
        gap: 26,
        color: "#5e6677",
        fontWeight: 800,
        fontSize: 15,
        cursor: "pointer",
    },
    fakeDivider: { width: 1, height: 34, background: "#d5dce8" },
    searchBtn: {
        border: "none",
        borderRadius: 999,
        background: "#3d1fbd",
        color: "#fff",
        fontWeight: 900,
        fontSize: 14,
        padding: "0 40px",
        height: 54,
        cursor: "pointer",
    },
    filterBtn: {
        border: "none",
        borderRadius: 999,
        background: "#f1f4f8",
        color: "#16045f",
        fontWeight: 800,
        fontSize: 16,
        padding: "0 24px",
        height: 54,
        cursor: "pointer",
    },
    mobileFilterBtn: {
        display: "none",
        border: "none",
        background: "#f1f4f8",
        color: "#3d1fbd",
        width: 50,
        height: 50,
        borderRadius: "50%",
        fontSize: 20,
    },
    cityPills: {
        display: "flex",
        justifyContent: "center",
        flexWrap: "wrap",
        gap: 14,
        maxWidth: 760,
    },
    cityPill: {
        border: "none",
        background: "#f5f7fb",
        color: "#3d1fbd",
        borderRadius: 7,
        padding: "13px 22px",
        fontWeight: 800,
        fontSize: 15,
        cursor: "pointer",
        boxShadow: "0 2px 8px rgba(20,20,60,.05)",
    },
    pageLabel: {
        color: "#16045f",
        fontWeight: 900,
        fontSize: 17,
        margin: "0 auto 14px",
        maxWidth: 1060,
    },
    mainLayout: {
        display: "grid",
        gridTemplateColumns: "minmax(0, 980px) 260px",
        gap: 24,
        justifyContent: "center",
        alignItems: "start",
    },
    resultsList: { display: "grid", gap: 20 },
    resultCard: {
        display: "grid",
        gridTemplateColumns: "320px minmax(0, 1fr)",
        background: "#d8d6e8",
        borderRadius: 14,
        overflow: "hidden",
        boxShadow: "0 10px 22px rgba(34, 23, 92, .13)",
    },
    resultImageLink: {
        display: "grid",
        gridTemplateColumns: "1fr",
        position: "relative",
        minHeight: 260,
        background: "#eee",
    },
    resultImage: {
        width: "100%",
        height: "100%",
        minHeight: 260,
        objectFit: "cover",
        display: "block",
    },
    resultImageFallback: {
        minHeight: 260,
        display: "flex",
        alignItems: "center",
        justifyContent: "center",
        color: "#777",
        fontWeight: 800,
    },
    superTag: {
        position: "absolute",
        left: 56,
        bottom: 16,
        background: "#5b3fe0",
        color: "#fff",
        fontWeight: 900,
        fontSize: 18,
        borderRadius: 8,
        padding: "12px 18px",
    },
    resultBody: {
        position: "relative",
        padding: "14px 30px 18px",
        display: "grid",
        gap: 16,
    },
    ribbon: {
        position: "absolute",
        top: -8,
        right: 16,
        width: 38,
        height: 52,
        background: "#c45b91",
        color: "#fff",
        borderRadius: "6px 6px 2px 2px",
        display: "flex",
        alignItems: "center",
        justifyContent: "center",
        fontSize: 18,
    },
    resultTitle: {
        textDecoration: "none",
        color: "#120066",
        fontSize: 20,
        fontWeight: 900,
        lineHeight: 1.35,
        paddingRight: 40,
    },
    resultDesc: {
        margin: 0,
        color: "#050819",
        fontSize: 16,
        fontWeight: 700,
        lineHeight: 1.42,
    },
    tagRow: { display: "flex", flexWrap: "wrap", gap: 8 },
    tag: {
        background: "#beb4e9",
        color: "#5936e8",
        borderRadius: 7,
        padding: "9px 10px",
        fontSize: 12,
        fontWeight: 700,
    },
    resultFooter: {
        display: "flex",
        justifyContent: "space-between",
        gap: 10,
        alignItems: "center",
        marginTop: "auto",
    },
    resultMetaLine: {
        display: "flex",
        flexWrap: "wrap",
        gap: 5,
        color: "#050819",
        fontSize: 16,
        fontWeight: 700,
    },
    resultActions: { display: "flex", gap: 8 },
    iconBtn: {
        width: 32,
        height: 32,
        borderRadius: "50%",
        background: "#5538d0",
        color: "#fff",
        textDecoration: "none",
        display: "inline-flex",
        alignItems: "center",
        justifyContent: "center",
        fontSize: 18,
    },
    whatsBtn: { background: "#34a853" },
    sidebarCard: {
        border: "1px solid #aaa4c9",
        borderRadius: 16,
        overflow: "hidden",
        background: "#d4d7da",
        padding: "8px 0 18px",
    },
    sidebarTitle: { display: "none" },
    sidebarList: { padding: "0" },
    sidebarItem: {
        display: "block",
        width: "100%",
        border: "none",
        background: "transparent",
        color: "#050819",
        textAlign: "left",
        padding: "10px 24px",
        fontSize: 16,
        fontWeight: 800,
        cursor: "pointer",
    },
    sidebarItemActive: { color: "#5b3fe0" },
    seeMore: {
        padding: "22px 24px 0",
        color: "#5b3fe0",
        fontWeight: 900,
        fontSize: 14,
    },
    modalBackdrop: {
        position: "fixed",
        inset: 0,
        background: "rgba(30, 42, 66, .54)",
        zIndex: 1000,
        display: "flex",
        alignItems: "center",
        justifyContent: "center",
        padding: 20,
    },
    modalCard: {
        width: "min(860px, 100%)",
        maxHeight: "92vh",
        background: "#fff",
        borderRadius: 22,
        overflow: "hidden",
        display: "grid",
        gridTemplateRows: "auto 1fr auto",
        boxShadow: "0 30px 90px rgba(0,0,0,.24)",
    },
    modalHead: {
        height: 66,
        display: "grid",
        gridTemplateColumns: "40px 1fr 40px",
        alignItems: "center",
        padding: "0 34px",
        color: "#16045f",
        fontSize: 18,
        textAlign: "center",
    },
    closeBtn: {
        border: "none",
        background: "transparent",
        fontSize: 32,
        lineHeight: 1,
        cursor: "pointer",
        color: "#1d2630",
    },
    modalBody: { padding: "28px 38px", overflow: "auto" },
    modalFoot: {
        borderTop: "1px solid #e4e8ef",
        display: "flex",
        justifyContent: "flex-end",
        alignItems: "center",
        gap: 80,
        padding: "18px 38px",
    },
    modalInputWrap: {
        border: "1px solid #d6e0ed",
        borderRadius: 16,
        height: 62,
        padding: "0 22px",
        display: "flex",
        alignItems: "center",
        gap: 16,
        marginBottom: 22,
    },
    inputIcon: { color: "#5b3fe0", fontSize: 28 },
    modalInput: {
        width: "100%",
        border: "1px solid #9bbcff",
        borderRadius: 8,
        height: 48,
        padding: "0 14px",
        outline: "none",
        fontSize: 16,
        color: "#40536b",
    },
    modalSelect: {
        width: "100%",
        border: "1px solid #d6e0ed",
        borderRadius: 8,
        height: 48,
        padding: "0 14px",
        outline: "none",
        fontSize: 15,
        color: "#40536b",
        background: "#fff",
    },
    modalCityGrid: {
        display: "flex",
        flexWrap: "wrap",
        justifyContent: "center",
        gap: 18,
        paddingTop: 26,
    },
    modalCityPill: {
        border: "none",
        background: "#f5f7fb",
        color: "#5b3ff0",
        borderRadius: 7,
        padding: "14px 22px",
        fontWeight: 800,
        fontSize: 17,
    },
    resetBtn: {
        border: "none",
        background: "transparent",
        textDecoration: "underline",
        fontSize: 16,
        fontWeight: 800,
        cursor: "pointer",
    },
    modalSearchBtn: {
        border: "none",
        background: "#5b3fe0",
        color: "#fff",
        borderRadius: 16,
        minWidth: 170,
        height: 58,
        fontSize: 16,
        fontWeight: 900,
        cursor: "pointer",
    },
    filterSection: {
        borderBottom: "1px solid #e4e8ef",
        padding: "18px 0 24px",
    },
    filterTitle: {
        margin: "0 0 18px",
        color: "#18212d",
        fontSize: 17,
        fontWeight: 900,
    },
    checkGrid: {
        display: "grid",
        gridTemplateColumns: "repeat(3, 1fr)",
        gap: 22,
    },
    checkLabel: {
        display: "flex",
        alignItems: "center",
        justifyContent: "space-between",
        gap: 12,
        color: "#40536b",
        fontWeight: 800,
        fontSize: 14,
    },
    checkBox: {
        width: 26,
        height: 26,
        appearance: "none",
        border: "1px solid #cbd7e5",
        borderRadius: 5,
        background: "#fff",
    },
    ageRow: { display: "grid", gridTemplateColumns: "1fr 1fr", gap: 20 },
    helpText: {
        color: "#40536b",
        fontSize: 16,
        fontWeight: 700,
        margin: "18px 0 0",
    },
    filterGrid: {
        display: "grid",
        gridTemplateColumns: "repeat(3, 1fr)",
        gap: 16,
    },
    emptyState: {
        background: "#fff",
        borderRadius: 14,
        border: "1px dashed #d8d5ea",
        padding: 20,
        textAlign: "center",
    },
    emptyTitle: {
        margin: 0,
        marginBottom: 6,
        fontSize: 18,
        fontWeight: 900,
        color: "#1b1550",
    },
    emptyText: { margin: 0, color: "#666", fontSize: 13 },
    errorBox: {
        background: "#fdecea",
        color: "#c62828",
        border: "1px solid #f5c6c6",
        borderRadius: 10,
        padding: "10px 12px",
        fontWeight: 800,
        fontSize: 12,
        marginBottom: 12,
    },
    loadSentinel: { height: 1 },
    loadingMore: {
        marginTop: 10,
        color: "#6f6a8f",
        fontWeight: 700,
        textAlign: "center",
        fontSize: 12,
    },
    skeletonWrap: { display: "grid", gap: 14 },
    skeletonBlock: { ...shimmer },
    resultCardSkeleton: {
        display: "grid",
        gridTemplateColumns: "220px minmax(0, 1fr)",
        gap: 12,
        borderRadius: 14,
        background: "#fff",
        padding: 10,
    },
    resultCardSkeletonBody: { display: "grid", gap: 8, alignContent: "start" },
};

if (typeof document !== "undefined") {
    if (!document.getElementById("Deep Escorts-searchpage-shimmer")) {
        const style = document.createElement("style");
        style.id = "Deep Escorts-searchpage-shimmer";
        style.innerHTML =
            "@keyframes Deep Escorts-shimmer { 0% { background-position: 100% 0; } 100% { background-position: -100% 0; } }";
        document.head.appendChild(style);
    }

    if (!document.getElementById("Deep Escorts-search-directory-layout")) {
        const style = document.createElement("style");
        style.id = "Deep Escorts-search-directory-layout";
        style.innerHTML = `
            .ww-result-gallery {
                grid-template-columns: 1fr !important;
            }

            .ww-mobile-only {
                display: none !important;
            }

            @media (max-width: 980px) {
                .search-top-row { display: none !important; }
                .search-main-layout { grid-template-columns: 1fr !important; gap: 14px !important; }
                .search-main-layout aside { display: none !important; }
                .ww-city-pills { display: none !important; }
                .ww-mobile-filter { display: inline-flex !important; align-items: center; justify-content: center; }
                .ww-desktop-filter { display: none !important; }
                .ww-search-bar {
                    width: 100% !important;
                    grid-template-columns: 50px 1fr 102px !important;
                    gap: 8px !important;
                    align-items: center !important;
                }
                .ww-fake-input {
                    height: 50px !important;
                    padding: 0 14px !important;
                    gap: 10px !important;
                    font-size: 14px !important;
                }
                .ww-search-btn {
                    height: 50px !important;
                    padding: 0 18px !important;
                    font-size: 13px !important;
                }
                .ww-result-card { display: block !important; margin: 0 2px; }
                .ww-result-gallery {
                    grid-template-columns: 1fr 1fr !important;
                    min-height: 250px !important;
                }
                .ww-result-gallery img {
                    min-height: 250px !important;
                    height: 250px !important;
                }
                .ww-mobile-only {
                    display: block !important;
                }
                .ww-result-card > div { padding: 14px 10px 12px !important; gap: 12px !important; }
                .ww-result-card a[style] { font-size: 18px !important; }
                .ww-modal-backdrop { align-items: stretch !important; padding: 0 !important; background: #fff !important; }
                .ww-modal-card { width: 100% !important; max-height: none !important; min-height: 100vh !important; border-radius: 0 !important; box-shadow: none !important; }
                .ww-filter-modal .ww-modal-card, .ww-search-modal .ww-modal-card { border-radius: 0 !important; }
            }

            @media (max-width: 620px) {
                body { background: #fff; }
                .ww-result-gallery {
                    min-height: 220px !important;
                }
                .ww-result-gallery img {
                    min-height: 220px !important;
                    height: 220px !important;
                }
            }
        `;
        document.head.appendChild(style);
    }
}

export { SearchPageSkeleton };
