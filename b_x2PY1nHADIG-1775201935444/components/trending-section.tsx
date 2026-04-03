"use client"

import Image from "next/image"
import { Flame, Clock, ArrowRight } from "lucide-react"
import { Button } from "@/components/ui/button"

const trendingArticles = [
  {
    id: 1,
    image: "/images/trending-1.jpg",
    category: "Business",
    categoryColor: "bg-tag-business",
    title:
      "Tech Giants Announce Collaborative AI Safety Initiative Across Industry",
    readTime: "4 min read",
    rank: 1,
  },
  {
    id: 2,
    image: "/images/trending-2.jpg",
    category: "Technology",
    categoryColor: "bg-tag-tech",
    title:
      "Electric Vehicle Sales Surge as New Battery Technology Doubles Range",
    readTime: "6 min read",
    rank: 2,
  },
  {
    id: 3,
    image: "/images/trending-3.jpg",
    category: "Finance",
    categoryColor: "bg-tag-breaking",
    title:
      "Global Markets React to Central Bank Policy Shifts and Rate Decisions",
    readTime: "5 min read",
    rank: 3,
  },
]

export function TrendingSection() {
  return (
    <section className="relative w-full overflow-hidden bg-background py-16 lg:py-20">
      {/* Subtle animated background */}
      <div className="pointer-events-none absolute inset-0 bg-gradient-to-tl from-teal/5 via-transparent to-primary/5 animate-gradient" />
      <div className="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        {/* Section Header */}
        <div className="mb-12 flex items-center justify-between">
          <div>
            <div className="mb-3 flex items-center gap-2">
              <div className="animate-float">
                <Flame className="h-5 w-5 text-primary" />
              </div>
              <span className="text-sm font-semibold uppercase tracking-wider text-gradient-primary">
                Trending Now
              </span>
            </div>
            <h2 className="text-3xl font-bold tracking-tight text-foreground sm:text-4xl">
              {"What's"} <span className="text-teal">Hot</span>
            </h2>
            <p className="mt-2 text-muted-foreground">
              The most read stories across our platform right now
            </p>
          </div>
          <Button
            variant="outline"
            className="hidden gap-2 border-border font-semibold text-foreground hover:bg-secondary sm:flex"
          >
            View All
            <ArrowRight className="h-4 w-4" />
          </Button>
        </div>

        {/* Trending Grid */}
        <div className="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3 lg:gap-8">
          {trendingArticles.map((article, index) => (
            <article
              key={article.id}
              className="card-lift group flex flex-col overflow-hidden rounded-xl border border-border bg-card transition-all hover:border-teal/50 animate-slide-in"
              style={{ animationDelay: `${index * 100}ms` }}
            >
              {/* Image Container */}
              <div className="relative aspect-[16/10] overflow-hidden">
                <Image
                  src={article.image}
                  alt={article.title}
                  fill
                  className="object-cover transition-transform duration-500 group-hover:scale-105"
                  sizes="(max-width: 640px) 100vw, (max-width: 1024px) 50vw, 33vw"
                />
                <div className="absolute inset-0 bg-gradient-to-t from-black/40 to-transparent" />

                {/* Rank Badge */}
                <div className="animate-pulse-glow absolute left-4 top-4 flex items-center gap-1.5 rounded-full bg-gradient-to-r from-primary to-teal px-3 py-1">
                  <Flame className="h-3.5 w-3.5 animate-float text-primary-foreground" />
                  <span className="text-xs font-bold text-primary-foreground">
                    #{article.rank}
                  </span>
                </div>

                {/* Category Badge */}
                <span
                  className={`absolute bottom-4 left-4 rounded-full px-3 py-1 text-xs font-semibold text-white ${article.categoryColor}`}
                >
                  {article.category}
                </span>
              </div>

              {/* Content */}
              <div className="flex flex-1 flex-col p-5">
                <h3 className="mb-4 line-clamp-2 text-lg font-bold leading-snug text-foreground transition-colors group-hover:text-primary">
                  {article.title}
                </h3>

                <div className="mt-auto flex items-center justify-between">
                  <div className="flex items-center gap-2 text-sm text-muted-foreground">
                    <Clock className="h-4 w-4" />
                    <span>{article.readTime}</span>
                  </div>

                  <Button
                    variant="ghost"
                    size="sm"
                    className="gap-1.5 font-semibold text-teal transition-all hover:bg-teal/10 hover:text-teal hover:scale-105"
                  >
                    Read More
                    <ArrowRight className="h-3.5 w-3.5 transition-transform group-hover:translate-x-1" />
                  </Button>
                </div>
              </div>
            </article>
          ))}
        </div>

        {/* Mobile View All Button */}
        <div className="mt-8 flex justify-center sm:hidden">
          <Button
            variant="outline"
            className="gap-2 border-border font-semibold text-foreground hover:bg-secondary"
          >
            View All Trending
            <ArrowRight className="h-4 w-4" />
          </Button>
        </div>
      </div>
    </section>
  )
}
