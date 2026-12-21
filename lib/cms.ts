/**
 * Headless WordPress content (cms.alamgirhossen.online → WPGraphQL).
 *
 * The site renders from WordPress when it is reachable. Any section that
 * WordPress can't provide (CMS down, empty section, network error) falls back
 * to the static copy in lib/data.ts, so a CMS problem never breaks the site.
 */
import * as fallback from "./data";
import type { Project, Testimonial } from "./data";

export type SiteContent = {
  site: typeof fallback.site;
  stats: typeof fallback.stats;
  services: typeof fallback.services;
  skillGroups: typeof fallback.skillGroups;
  headlessFlow: typeof fallback.headlessFlow;
  modernStacks: typeof fallback.modernStacks;
  signatureBuilds: typeof fallback.signatureBuilds;
  projects: Project[];
  experience: typeof fallback.experience;
  education: typeof fallback.education;
  journey: typeof fallback.journey;
  clients: typeof fallback.clients;
  testimonials: Testimonial[];
  marqueeTech: string[];
};

const ENDPOINT =
  process.env.WORDPRESS_GRAPHQL_URL || "https://cms.alamgirhossen.online/graphql";

/** Seconds between background refreshes of CMS content (keep in sync with app/page.tsx). */
export const CMS_REVALIDATE = 300;

const ORDER = "{ orderby: { field: MENU_ORDER, order: ASC } }";

const QUERY = `query PortfolioContent {
  portfolioSettings {
    name firstName role tagline email phone phoneRaw location linkedin github availability
    stats { value suffix label }
    journey { year what }
    clients { name flag }
    marqueeTech
    headlessFlow { step desc }
    modernStacks { name stack use }
  }
  portfolioProjects(first: 100, where: ${ORDER}) { nodes { details { title url domain desc role category tags flag } } }
  portfolioServices(first: 100, where: ${ORDER}) { nodes { details { title desc icon } } }
  portfolioBuilds(first: 100, where: ${ORDER}) { nodes { details { title kind desc tags accent } } }
  portfolioTestimonials(first: 100, where: ${ORDER}) { nodes { details { title role flag quote photo } } }
  portfolioExperiences(first: 100, where: ${ORDER}) { nodes { details { title company place period points tags } } }
  portfolioEducationItems(first: 100, where: ${ORDER}) { nodes { details { title school year note } } }
  portfolioSkillGroups(first: 100, where: ${ORDER}) { nodes { details { title desc skills } } }
}`.replace(/\s+/g, " ");

type Str = string | null | undefined;
type Nodes<T> = { nodes?: ({ details?: T | null } | null)[] | null } | null | undefined;

type CmsData = {
  portfolioSettings?: {
    name?: Str; firstName?: Str; role?: Str; tagline?: Str; email?: Str; phone?: Str;
    phoneRaw?: Str; location?: Str; linkedin?: Str; github?: Str; availability?: Str;
    stats?: { value?: number | null; suffix?: Str; label?: Str }[] | null;
    journey?: { year?: Str; what?: Str }[] | null;
    clients?: { name?: Str; flag?: Str }[] | null;
    marqueeTech?: Str[] | null;
    headlessFlow?: { step?: Str; desc?: Str }[] | null;
    modernStacks?: { name?: Str; stack?: Str; use?: Str }[] | null;
  } | null;
  portfolioProjects?: Nodes<{ title?: Str; url?: Str; domain?: Str; desc?: Str; role?: Str; category?: Str; tags?: Str[]; flag?: Str }>;
  portfolioServices?: Nodes<{ title?: Str; desc?: Str; icon?: Str }>;
  portfolioBuilds?: Nodes<{ title?: Str; kind?: Str; desc?: Str; tags?: Str[]; accent?: Str }>;
  portfolioTestimonials?: Nodes<{ title?: Str; role?: Str; flag?: Str; quote?: Str; photo?: Str }>;
  portfolioExperiences?: Nodes<{ title?: Str; company?: Str; place?: Str; period?: Str; points?: Str[]; tags?: Str[] }>;
  portfolioEducationItems?: Nodes<{ title?: Str; school?: Str; year?: Str; note?: Str }>;
  portfolioSkillGroups?: Nodes<{ title?: Str; desc?: Str; skills?: Str[] }>;
};

const s = (v: Str) => (typeof v === "string" ? v.trim() : "");
const list = (v: Str[] | null | undefined) => (v ?? []).map(s).filter(Boolean);
const details = <T,>(conn: Nodes<T>) =>
  (conn?.nodes ?? []).map((n) => n?.details).filter((d): d is T => !!d);

/** Use the CMS list only when it actually has items. */
function pick<T>(cms: T[], fallbackList: T[]): T[] {
  return cms.length > 0 ? cms : fallbackList;
}

const CATEGORIES = fallback.projectCategories.filter((c) => c !== "All") as Project["category"][];

export function staticContent(): SiteContent {
  return {
    site: fallback.site,
    stats: fallback.stats,
    services: fallback.services,
    skillGroups: fallback.skillGroups,
    headlessFlow: fallback.headlessFlow,
    modernStacks: fallback.modernStacks,
    signatureBuilds: fallback.signatureBuilds,
    projects: fallback.projects,
    experience: fallback.experience,
    education: fallback.education,
    journey: fallback.journey,
    clients: fallback.clients,
    testimonials: fallback.testimonials,
    marqueeTech: fallback.marqueeTech,
  };
}

function fromCms(d: CmsData): SiteContent {
  const base = staticContent();
  const st = d.portfolioSettings ?? {};

  const site = { ...base.site };
  for (const key of Object.keys(site) as (keyof typeof site)[]) {
    const v = s((st as Record<string, Str>)[key]);
    if (v) site[key] = v;
  }

  return {
    site,
    stats: pick(
      (st.stats ?? [])
        .filter((x) => s(x?.label))
        .map((x) => ({ value: Number(x.value) || 0, suffix: s(x.suffix), label: s(x.label) })),
      base.stats
    ),
    journey: pick(
      (st.journey ?? []).filter((x) => s(x?.year)).map((x) => ({ year: s(x.year), what: s(x.what) })),
      base.journey
    ),
    clients: pick(
      (st.clients ?? []).filter((x) => s(x?.name)).map((x) => ({ name: s(x.name), flag: s(x.flag) || "🌐" })),
      base.clients
    ),
    marqueeTech: pick(list(st.marqueeTech), base.marqueeTech),
    headlessFlow: pick(
      (st.headlessFlow ?? []).filter((x) => s(x?.step)).map((x) => ({ step: s(x.step), desc: s(x.desc) })),
      base.headlessFlow
    ),
    modernStacks: pick(
      (st.modernStacks ?? [])
        .filter((x) => s(x?.name))
        .map((x) => ({ name: s(x.name), stack: s(x.stack), use: s(x.use) })),
      base.modernStacks
    ),
    projects: pick(
      details(d.portfolioProjects)
        .filter((p) => s(p.title) && s(p.url))
        .map((p) => {
          const category = s(p.category) as Project["category"];
          return {
            title: s(p.title),
            url: s(p.url),
            domain: s(p.domain) || s(p.url).replace(/^https?:\/\/(www\.)?/, "").replace(/\/$/, ""),
            desc: s(p.desc),
            role: s(p.role),
            category: CATEGORIES.includes(category) ? category : "Corporate",
            tags: list(p.tags),
            flag: s(p.flag) || "🌐",
          };
        }),
      base.projects
    ),
    services: pick(
      details(d.portfolioServices)
        .filter((x) => s(x.title))
        .map((x) => ({ title: s(x.title), desc: s(x.desc), icon: s(x.icon) || "theme" })),
      base.services
    ),
    signatureBuilds: pick(
      details(d.portfolioBuilds)
        .filter((x) => s(x.title))
        .map((x) => ({
          title: s(x.title),
          kind: s(x.kind),
          desc: s(x.desc),
          tags: list(x.tags),
          accent: s(x.accent) || "lime",
        })),
      base.signatureBuilds
    ),
    testimonials: pick(
      details(d.portfolioTestimonials)
        .filter((x) => s(x.title) && s(x.quote))
        .map((x) => ({
          name: s(x.title),
          role: s(x.role),
          flag: s(x.flag) || "🌐",
          quote: s(x.quote),
          ...(s(x.photo) ? { photo: s(x.photo) } : {}),
        })),
      base.testimonials
    ),
    experience: pick(
      details(d.portfolioExperiences)
        .filter((x) => s(x.title))
        .map((x) => ({
          role: s(x.title),
          company: s(x.company),
          place: s(x.place),
          period: s(x.period),
          points: list(x.points),
          tags: list(x.tags),
        })),
      base.experience
    ),
    education: pick(
      details(d.portfolioEducationItems)
        .filter((x) => s(x.title))
        .map((x) => ({ degree: s(x.title), school: s(x.school), year: s(x.year), note: s(x.note) })),
      base.education
    ),
    skillGroups: pick(
      details(d.portfolioSkillGroups)
        .filter((x) => s(x.title))
        .map((x) => ({ title: s(x.title), desc: s(x.desc), skills: list(x.skills) })),
      base.skillGroups
    ),
  };
}

export async function getSiteContent(): Promise<SiteContent> {
  try {
    const res = await fetch(`${ENDPOINT}?query=${encodeURIComponent(QUERY)}`, {
      headers: { Accept: "application/json" },
      next: { revalidate: CMS_REVALIDATE },
      signal: AbortSignal.timeout(10_000),
    });
    if (!res.ok) throw new Error(`CMS responded ${res.status}`);
    const json = (await res.json()) as { data?: CmsData; errors?: { message: string }[] };
    if (!json.data) throw new Error(json.errors?.[0]?.message || "CMS returned no data");
    return fromCms(json.data);
  } catch (err) {
    console.warn("[cms] using static content:", err instanceof Error ? err.message : err);
    return staticContent();
  }
}
