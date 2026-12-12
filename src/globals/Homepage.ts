import type { GlobalConfig } from 'payload'

export const Homepage: GlobalConfig = {
  slug: 'homepage',
  access: {
    read: () => true,
  },
  fields: [
    {
      name: 'heroBadge',
      type: 'text',
      localized: true,
      admin: {
        description: 'Small pill above the title, e.g. "Available for work"',
      },
    },
    {
      name: 'heroTitle',
      type: 'text',
      localized: true,
      required: true,
    },
    {
      name: 'heroSubtitle',
      type: 'textarea',
      localized: true,
    },
    {
      name: 'primaryCTA',
      type: 'group',
      fields: [
        {
          name: 'label',
          type: 'text',
          localized: true,
        },
        {
          name: 'url',
          type: 'text',
        },
      ],
    },
    {
      name: 'secondaryCTA',
      type: 'group',
      fields: [
        {
          name: 'label',
          type: 'text',
          localized: true,
        },
        {
          name: 'url',
          type: 'text',
        },
      ],
    },
    {
      name: 'stats',
      type: 'array',
      fields: [
        {
          name: 'value',
          type: 'text',
          required: true,
        },
        {
          name: 'label',
          type: 'text',
          localized: true,
          required: true,
        },
      ],
      maxRows: 4,
    },
    {
      name: 'featuredProjects',
      type: 'relationship',
      hasMany: true,
      relationTo: 'projects',
      maxRows: 6,
    },
    {
      name: 'featuredTestimonials',
      type: 'relationship',
      hasMany: true,
      relationTo: 'testimonials',
      maxRows: 6,
    },
  ],
}
