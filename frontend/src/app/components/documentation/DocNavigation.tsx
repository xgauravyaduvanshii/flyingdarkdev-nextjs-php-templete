"use client"
import Link from "next/link"
import { useEffect, useState } from "react"
import { Icon } from '@iconify/react/dist/iconify.js'
import { motion } from 'framer-motion'

export const DocNavigation = () => {
    const [activeSection, setActiveSection] = useState("version")

    function handleSectionChange(section: string) {
        setActiveSection(section)
    }

    useEffect(() => {
        const handleScroll = () => {
            const sections = ["version", "structure", "start", "configuration"]
            const scrollPosition = window.scrollY + 100

            for (const section of sections) {
                const element = document.getElementById(section)
                if (element) {
                    const { offsetTop, offsetHeight } = element
                    if (scrollPosition >= offsetTop && scrollPosition < offsetTop + offsetHeight) {
                        setActiveSection(section)
                        break
                    }
                }
            }
        }

        window.addEventListener('scroll', handleScroll)
        return () => window.removeEventListener('scroll', handleScroll)
    }, [])

    const navigationItems = [
        {
            id: 1,
            title: "Tech Stack",
            hash: "version",
            icon: "carbon:chip",
            description: "Technologies & versions"
        },
        {
            id: 2,
            title: "Project Structure",
            hash: "structure",
            icon: "carbon:folder",
            description: "File organization"
        },
        {
            id: 3,
            title: "Quick Start",
            hash: "start",
            icon: "carbon:rocket",
            description: "Get started fast"
        },
        {
            id: 4,
            title: "Configuration",
            hash: "configuration",
            icon: "carbon:settings",
            description: "Setup & customization"
        }
    ]

    return (
        <div className="space-y-6">
            <div className="space-y-4">
                <h3 className="text-lg font-medium text-dark_black dark:text-white flex items-center gap-2">
                    <Icon icon="carbon:document-blank" className="w-5 h-5" />
                    Navigation
                </h3>
                
                <div className="space-y-2">
                    {navigationItems.map((item, index) => (
                        <motion.div
                            key={item.id}
                            initial={{ opacity: 0, x: -20 }}
                            animate={{ opacity: 1, x: 0 }}
                            transition={{ duration: 0.3, delay: index * 0.1 }}
                        >
                            <Link
                                href={`#${item.hash}`}
                                onClick={() => handleSectionChange(item.hash)}
                                className={`
                                    group relative flex items-start gap-3 p-4 rounded-xl transition-all duration-200
                                    ${activeSection === item.hash 
                                        ? 'bg-purple_blue/10 border border-purple_blue/20' 
                                        : 'border border-purple_blue/10 hover:bg-purple_blue/5'
                                    }
                                `}
                            >
                                <div className={`
                                    flex-shrink-0 w-10 h-10 rounded-lg flex items-center justify-center transition-all duration-200
                                    ${activeSection === item.hash 
                                        ? 'bg-purple_blue text-white' 
                                        : 'bg-purple_blue/10 text-purple_blue group-hover:bg-purple_blue/20'
                                    }
                                `}>
                                    <Icon icon={item.icon} className="w-5 h-5" />
                                </div>
                                
                                <div className="flex-1 min-w-0">
                                    <h4 className={`
                                        font-medium transition-colors duration-200
                                        ${activeSection === item.hash ? 'text-dark_black dark:text-white' : 'text-dark_black/80 dark:text-white/80 group-hover:text-dark_black dark:group-hover:text-white'}
                                    `}>
                                        {item.title}
                                    </h4>
                                    <p className="text-sm text-dark_black/60 dark:text-white/60">
                                        {item.description}
                                    </p>
                                </div>
                                
                                {activeSection === item.hash && (
                                    <motion.div
                                        initial={{ scale: 0 }}
                                        animate={{ scale: 1 }}
                                        className="flex-shrink-0 w-2 h-2 rounded-full bg-purple_blue mt-2"
                                    />
                                )}
                            </Link>
                        </motion.div>
                    ))}
                </div>
            </div>

            <div className="rounded-xl bg-purple_blue/10 border border-purple_blue/20 p-4 space-y-3">
                <div className="flex items-center gap-2">
                    <Icon icon="carbon:information" className="w-4 h-4 text-purple_blue" />
                    <h4 className="text-sm font-medium text-dark_black dark:text-white">Need Help?</h4>
                </div>
                <p className="text-xs text-dark_black/60 dark:text-white/60 leading-relaxed">
                    Can't find what you're looking for? Check out our FAQ or contact support for assistance.
                </p>
                <button className="w-full py-2 px-3 rounded-lg bg-purple_blue/10 hover:bg-purple_blue/20 text-sm text-purple_blue transition-colors duration-200 border border-purple_blue/20">
                    Get Support
                </button>
            </div>
        </div>
    )
}