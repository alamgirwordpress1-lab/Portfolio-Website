"use client";

import { createContext, useContext, type ReactNode } from "react";
import type { SiteContent } from "./cms";

const ContentContext = createContext<SiteContent | null>(null);

/** Makes the page's CMS content available to every section component. */
export function ContentProvider({ value, children }: { value: SiteContent; children: ReactNode }) {
  return <ContentContext.Provider value={value}>{children}</ContentContext.Provider>;
}

export function useContent(): SiteContent {
  const value = useContext(ContentContext);
  if (!value) throw new Error("useContent() must be used inside <ContentProvider>");
  return value;
}
