"use client"

import Image from "next/image"
import { Clock, ArrowRight, Zap } from "lucide-react"
import { Button } from "@/components/ui/button"

const galleryImages = [
  {
    src: "/images/news-hero-1.jpg",
    alt: "City skyline at night",
    category: "World",
    span: "row-span-2",
  },
  {
    src: "/images/news-hero-2.jpg",
    alt: "Sports action shot",
    category: "Sports",
    span: "",
  },
  {
    src: "/images/news-hero-3.jpg",
    alt: "Technology innovation",
    category: "Tech",
    span: "",
  },
]

export function BreakingNewsHero() {
  return (
    <section className="relative w-full overflow-hidden bg-background py-8 lg:py-12">
      {/* Animated background gradient */}
      <div className="pointer-events-none absolute inset-0 bg-gradient-to-br from-primary/5 via-transparent to-teal/5 animate-gradient" />
      <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div className="grid grid-cols-1 gap-8 lg:grid-cols-2 lg:gap-12">
          {/* Left side - Headline */}
          <div className="flex flex-col justify-center">
            <div className="mb-6 flex items-center gap-3">
              <span className="animate-pulse-glow inline-flex items-center gap-2 rounded-full bg-primary px-4 py-1.5 text-sm font-bold text-primary-foreground">
                <span className="relative flex h-2 w-2">
                  <span className="absolute inline-flex h-full w-full animate-ping rounded-full bg-primary-foreground opacity-75"></span>
                  <span className="relative inline-flex h-2 w-2 rounded-full bg-primary-foreground"></span>
                </span>
                BREAKING NEWS
              </span>
              <span className="text-sm text-muted-foreground">Just now</span>
            </div>

            <h1 className="animate-slide-in mb-6 text-balance text-4xl font-black leading-tight tracking-tight text-foreground sm:text-5xl lg:text-6xl">
              Global Summit Reaches{" "}
              <span className="text-gradient-primary">Historic Climate</span>{" "}
              Agreement
            </h1>

            <p className="mb-8 max-w-xl text-pretty text-lg leading-relaxed text-muted-foreground">
              World leaders from over 190 nations have committed to unprecedented
              measures to combat climate change, marking a turning point in
              international environmental policy.
            </p>

            <div className="mb-8 flex items-center gap-6">
              <div className="flex items-center gap-2 text-sm text-muted-foreground">
                <Clock className="h-4 w-4" />
                <span>5 min read</span>
              </div>
              <div className="h-4 w-px bg-border" />
              <span className="text-sm text-muted-foreground">
                By Sarah Mitchell
              </span>
            </div>

            <Button
              size="lg"
              className="group w-fit gap-2 bg-gradient-to-r from-primary to-teal font-semibold text-primary-foreground transition-all hover-glow-orange hover:scale-105"
            >
              Read Full Story
              <ArrowRight className="h-4 w-4 transition-transform group-hover:translate-x-1" />
            </Button>
          </div>

          {/* Right side - Masonry Gallery */}
          <div className="grid grid-cols-2 gap-4">
            {/* Large image spanning two rows */}
            <div className="card-lift relative row-span-2 overflow-hidden rounded-xl border border-border/50">
              <Image
                src={galleryImages[0].src}
                alt={galleryImages[0].alt}
                fill
                className="object-cover transition-transform duration-500 hover:scale-110"
                sizes="(max-width: 768px) 50vw, 25vw"
              />
              <div className="absolute inset-0 bg-gradient-to-t from-black/70 via-black/20 to-transparent" />
              <span className="animate-pulse-glow-teal absolute bottom-4 left-4 rounded-full bg-teal px-3 py-1 text-xs font-semibold text-accent-foreground">
                {galleryImages[0].category}
              </span>
            </div>

            {/* Two smaller images stacked */}
            <div className="card-lift relative aspect-[4/3] overflow-hidden rounded-xl border border-border/50">
              <Image
                src={galleryImages[1].src}
                alt={galleryImages[1].alt}
                fill
                className="object-cover transition-transform duration-500 hover:scale-110"
                sizes="(max-width: 768px) 50vw, 25vw"
              />
              <div className="absolute inset-0 bg-gradient-to-t from-black/70 via-black/20 to-transparent" />
              <span className="absolute bottom-4 left-4 rounded-full bg-tag-sports px-3 py-1 text-xs font-semibold text-white">
                {galleryImages[1].category}
              </span>
            </div>

            <div className="card-lift relative aspect-[4/3] overflow-hidden rounded-xl border border-border/50">
              <Image
                src={galleryImages[2].src}
                alt={galleryImages[2].alt}
                fill
                className="object-cover transition-transform duration-500 hover:scale-110"
                sizes="(max-width: 768px) 50vw, 25vw"
              />
              <div className="absolute inset-0 bg-gradient-to-t from-black/70 via-black/20 to-transparent" />
              <span className="absolute bottom-4 left-4 rounded-full bg-primary px-3 py-1 text-xs font-semibold text-white">
                {galleryImages[2].category}
              </span>
            </div>
          </div>
        </div>
      </div>
    </section>
  )
}
