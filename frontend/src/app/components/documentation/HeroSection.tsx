'use client'
import { motion } from 'framer-motion'
import { Icon } from '@iconify/react/dist/iconify.js'
import Link from 'next/link'

export const HeroSection = () => {
  return (
    <section className='relative w-full pt-44 pb-10 before:absolute before:w-full before:h-full before:bg-linear-to-r before:from-blue_gradient before:via-white before:to-yellow_gradient before:rounded-full before:top-24 before:blur-3xl before:-z-10 dark:before:from-dark_blue_gradient dark:before:via-black dark:before:to-dark_yellow_gradient dark:before:rounded-full dark:before:blur-3xl dark:before:-z-10'>
      <div className='container relative z-10'>
        <motion.div
          initial={{ opacity: 0, y: 20 }}
          animate={{ opacity: 1, y: 0 }}
          transition={{ duration: 0.6 }}
          className='text-center space-y-8'
        >
          <div className='inline-flex items-center gap-2 px-4 py-2 rounded-full bg-purple_blue/10 border border-purple_blue/20 text-purple_blue text-sm font-medium'>
            <Icon icon='carbon:document-blank' className='w-4 h-4' />
            <span>FlyingDarkDev Documentation</span>
          </div>
          
          <h1 className='text-4xl md:text-7xl text-5xl font-medium text-dark_black dark:text-white leading-tight'>
            Welcome to the
            <br />
            <span className='text-purple_blue'>
              FlyingDarkDev
            </span>
            <br />
            Documentation
          </h1>
          
          <p className='text-lg md:text-xl max-w-3xl mx-auto text-dark_black/60 dark:text-white/60 leading-relaxed'>
            Master the art of modern web development with our comprehensive guides, 
            API references, and best practices. Build amazing applications with 
            cutting-edge technologies.
          </p>
          
          <div className='flex flex-col sm:flex-row gap-4 justify-center items-center pt-4'>
            <Link
              href='#version'
              className='group bg-purple_blue text-white font-medium flex flex-row justify-between items-center py-2 md:py-3 px-5 rounded-full max-w-64 w-full border border-purple_blue transition-all duration-200 ease-in-out hover:bg-transparent hover:text-purple_blue'
            >
              <span className='flex text-start transform transition-transform duration-200 ease-in-out group-hover:translate-x-28'>
                Get Started
              </span>
              <svg
                width='40'
                height='40'
                viewBox='0 0 40 40'
                fill='none'
                xmlns='http://www.w3.org/2000/svg'
                className='transform transition-transform duration-200 ease-in-out group-hover:-translate-x-44 group-hover:rotate-45'>
                <rect
                  width='40'
                  height='40'
                  rx='20'
                  className='fill-white transition-colors duration-200 ease-in-out group-hover:fill-purple_blue'
                />
                <path
                  d='M15.832 15.3334H24.1654V23.6667'
                  className='stroke-[#1B1D1E] transition-colors duration-200 ease-in-out group-hover:stroke-white'
                  strokeWidth='1.66667'
                  strokeLinecap='round'
                  strokeLinejoin='round'
                />
                <path
                  d='M15.832 23.6667L24.1654 15.3334'
                  className='stroke-[#1B1D1E] transition-colors duration-500 ease-in-out group-hover:stroke-white'
                  strokeWidth='1.66667'
                  strokeLinecap='round'
                  strokeLinejoin='round'
                />
              </svg>
            </Link>
            
            <Link
              href='#start'
              className='inline-flex items-center gap-2 px-6 py-3 rounded-full border border-purple_blue/20 text-purple_blue font-medium transition-all duration-200 hover:bg-purple_blue/10'
            >
              <Icon icon='carbon:code' className='w-5 h-5' />
              Quick Start
            </Link>
          </div>
          
          <div className='grid grid-cols-2 lg:grid-cols-4 gap-8 pt-12 max-w-4xl mx-auto'>
            <div className='text-center space-y-2'>
              <div className='text-3xl lg:text-4xl font-bold text-purple_blue'>50+</div>
              <div className='text-sm text-dark_black/60 dark:text-white/60'>Components</div>
            </div>
            <div className='text-center space-y-2'>
              <div className='text-3xl lg:text-4xl font-bold text-purple'>100%</div>
              <div className='text-sm text-dark_black/60 dark:text-white/60'>TypeScript</div>
            </div>
            <div className='text-center space-y-2'>
              <div className='text-3xl lg:text-4xl font-bold text-blue'>24/7</div>
              <div className='text-sm text-dark_black/60 dark:text-white/60'>Support</div>
            </div>
            <div className='text-center space-y-2'>
              <div className='text-3xl lg:text-4xl font-bold text-green'>v2.0</div>
              <div className='text-sm text-dark_black/60 dark:text-white/60'>Latest</div>
            </div>
          </div>
        </motion.div>
      </div>
    </section>
  )
}
