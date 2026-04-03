import { Trophy, Medal, Award, TrendingUp } from "lucide-react"
import { Avatar, AvatarFallback, AvatarImage } from "@/components/ui/avatar"

// Pre-formatted data to prevent hydration mismatches
const leaderboardData = [
  {
    rank: 1,
    name: "Alex Chen",
    username: "@alexchen",
    avatar: "https://i.pravatar.cc/150?u=alex",
    points: "12,847",
    articles: "156",
  },
  {
    rank: 2,
    name: "Maria Santos",
    username: "@msantos",
    avatar: "https://i.pravatar.cc/150?u=maria",
    points: "11,234",
    articles: "142",
  },
  {
    rank: 3,
    name: "James Wilson",
    username: "@jwilson",
    avatar: "https://i.pravatar.cc/150?u=james",
    points: "9,876",
    articles: "128",
  },
  {
    rank: 4,
    name: "Emily Park",
    username: "@emilyp",
    avatar: "https://i.pravatar.cc/150?u=emily",
    points: "8,543",
    articles: "98",
  },
  {
    rank: 5,
    name: "David Kumar",
    username: "@dkumar",
    avatar: "https://i.pravatar.cc/150?u=david",
    points: "7,291",
    articles: "87",
  },
  {
    rank: 6,
    name: "Sophie Laurent",
    username: "@sophiel",
    avatar: "https://i.pravatar.cc/150?u=sophie",
    points: "6,854",
    articles: "76",
  },
]

function getMedalStyles(rank: number) {
  switch (rank) {
    case 1:
      return {
        icon: Trophy,
        bgColor: "bg-gold/10",
        borderColor: "border-gold/30",
        iconColor: "text-gold",
        rankBg: "bg-gold",
      }
    case 2:
      return {
        icon: Medal,
        bgColor: "bg-silver/10",
        borderColor: "border-silver/30",
        iconColor: "text-silver",
        rankBg: "bg-silver",
      }
    case 3:
      return {
        icon: Award,
        bgColor: "bg-bronze/10",
        borderColor: "border-bronze/30",
        iconColor: "text-bronze",
        rankBg: "bg-bronze",
      }
    default:
      return {
        icon: null,
        bgColor: "bg-secondary/50",
        borderColor: "border-border",
        iconColor: "",
        rankBg: "bg-muted",
      }
  }
}

export function CommunityLeaderboard() {
  return (
    <section className="relative w-full overflow-hidden bg-card py-16 lg:py-20">
      <div className="animate-shimmer pointer-events-none absolute inset-0" />
      <div className="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div className="mb-12 flex items-center justify-between">
          <div>
            <div className="mb-3 flex items-center gap-2">
              <div className="animate-float">
                <TrendingUp className="h-5 w-5 text-teal" />
              </div>
              <span className="text-sm font-semibold uppercase tracking-wider text-teal">
                Community
              </span>
            </div>
            <h2 className="text-3xl font-bold tracking-tight text-foreground sm:text-4xl">
              Top <span className="text-gradient-primary">Contributors</span>
            </h2>
            <p className="mt-2 text-muted-foreground">
              Recognizing our most active community members this month
            </p>
          </div>
        </div>

        <div className="space-y-4">
          {leaderboardData.map((user, index) => {
            const styles = getMedalStyles(user.rank)
            const IconComponent = styles.icon

            return (
              <div
                key={user.rank}
                className={`card-lift flex items-center gap-4 rounded-xl border p-4 animate-slide-in sm:gap-6 sm:p-6 ${styles.bgColor} ${styles.borderColor} ${user.rank === 1 ? "animate-border-pulse" : ""}`}
                style={{ animationDelay: `${index * 80}ms` }}
              >
                <div
                  className={`flex h-10 w-10 flex-shrink-0 items-center justify-center rounded-full text-sm font-bold sm:h-12 sm:w-12 sm:text-base ${styles.rankBg} ${user.rank <= 3 ? "text-background" : "text-foreground"}`}
                >
                  {user.rank}
                </div>

                <Avatar className="h-12 w-12 flex-shrink-0 border-2 border-border sm:h-14 sm:w-14">
                  <AvatarImage src={user.avatar} alt={user.name} />
                  <AvatarFallback className="bg-secondary text-foreground">
                    {user.name
                      .split(" ")
                      .map((n) => n[0])
                      .join("")}
                  </AvatarFallback>
                </Avatar>

                <div className="min-w-0 flex-1">
                  <div className="flex items-center gap-2">
                    <h3 className="truncate text-base font-semibold text-foreground sm:text-lg">
                      {user.name}
                    </h3>
                    {IconComponent && (
                      <IconComponent
                        className={`h-4 w-4 flex-shrink-0 sm:h-5 sm:w-5 ${styles.iconColor}`}
                      />
                    )}
                  </div>
                  <p className="truncate text-sm text-muted-foreground">
                    {user.username}
                  </p>
                </div>

                <div className="hidden gap-8 sm:flex">
                  <div className="text-right">
                    <p className="text-lg font-bold text-foreground">
                      {user.points}
                    </p>
                    <p className="text-xs text-muted-foreground">Points</p>
                  </div>
                  <div className="text-right">
                    <p className="text-lg font-bold text-foreground">
                      {user.articles}
                    </p>
                    <p className="text-xs text-muted-foreground">Articles</p>
                  </div>
                </div>

                <div className="flex-shrink-0 text-right sm:hidden">
                  <p className="text-base font-bold text-foreground">
                    {user.points}
                  </p>
                  <p className="text-xs text-muted-foreground">pts</p>
                </div>
              </div>
            )
          })}
        </div>
      </div>
    </section>
  )
}
