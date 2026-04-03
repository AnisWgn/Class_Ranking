"use client"

import { Search, Bell, Menu } from "lucide-react"
import { Button } from "@/components/ui/button"

const navLinks = [
  { label: "Home", href: "#" },
  { label: "World", href: "#" },
  { label: "Politics", href: "#" },
  { label: "Business", href: "#" },
  { label: "Tech", href: "#" },
  { label: "Sports", href: "#" },
]

export function NewsNavbar() {
  return (
    <header className="sticky top-0 z-50 w-full border-b border-border bg-background/95 backdrop-blur supports-[backdrop-filter]:bg-background/60">
      <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div className="flex h-16 items-center justify-between">
          {/* Logo */}
          <div className="flex items-center gap-8">
            <a href="#" className="group flex items-center gap-2">
              <div className="flex h-9 w-9 animate-pulse-glow items-center justify-center rounded-lg bg-gradient-to-br from-primary to-teal transition-transform group-hover:scale-110">
                <span className="text-lg font-black text-primary-foreground">
                  P
                </span>
              </div>
              <span className="text-xl font-bold tracking-tight text-foreground">
                Pul<span className="text-gradient-primary">se</span>
              </span>
            </a>

            {/* Desktop Navigation */}
            <nav className="hidden items-center gap-1 lg:flex">
              {navLinks.map((link) => (
                <a
                  key={link.label}
                  href={link.href}
                  className="relative rounded-md px-3 py-2 text-sm font-medium text-muted-foreground transition-all hover:text-foreground after:absolute after:bottom-0 after:left-1/2 after:h-0.5 after:w-0 after:bg-gradient-to-r after:from-primary after:to-teal after:transition-all after:duration-300 hover:after:left-0 hover:after:w-full"
                >
                  {link.label}
                </a>
              ))}
            </nav>
          </div>

          {/* Right Side Actions */}
          <div className="flex items-center gap-2">
            {/* Search */}
            <Button
              variant="ghost"
              size="icon"
              className="text-muted-foreground hover:bg-secondary hover:text-foreground"
            >
              <Search className="h-5 w-5" />
              <span className="sr-only">Search</span>
            </Button>

            {/* Notifications */}
            <Button
              variant="ghost"
              size="icon"
              className="relative text-muted-foreground hover:bg-secondary hover:text-foreground"
            >
              <Bell className="h-5 w-5" />
              <span className="absolute right-1.5 top-1.5 h-2 w-2 animate-pulse rounded-full bg-primary" />
              <span className="sr-only">Notifications</span>
            </Button>

            {/* Subscribe Button */}
            <Button className="ml-2 hidden bg-gradient-to-r from-primary to-teal font-semibold text-primary-foreground transition-all hover:scale-105 hover-glow-teal sm:flex">
              Subscribe
            </Button>

            {/* Mobile Menu */}
            <Button
              variant="ghost"
              size="icon"
              className="text-muted-foreground hover:bg-secondary hover:text-foreground lg:hidden"
            >
              <Menu className="h-5 w-5" />
              <span className="sr-only">Menu</span>
            </Button>
          </div>
        </div>
      </div>
    </header>
  )
}
