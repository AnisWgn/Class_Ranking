import { NewsNavbar } from "@/components/news-navbar"
import { BreakingNewsHero } from "@/components/breaking-news-hero"
import { CommunityLeaderboard } from "@/components/community-leaderboard"
import { TrendingSection } from "@/components/trending-section"
import { NewsFooter } from "@/components/news-footer"

export default function NewsLandingPage() {
  return (
    <div className="min-h-screen bg-background">
      <NewsNavbar />
      <main>
        <BreakingNewsHero />
        <CommunityLeaderboard />
        <TrendingSection />
      </main>
      <NewsFooter />
    </div>
  )
}
