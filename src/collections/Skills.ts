import type { CollectionConfig } from 'payload'

import { slugField } from 'payload'
import { slugifyLocalized } from '../fields/slugifyLocalized'

import { anyone } from '../access/anyone'
import { authenticated } from '../access/authenticated'

export const Skills: CollectionConfig = {
  slug: 'skills',
  access: {
    create: authenticated,
    delete: authenticated,
    read: anyone,
    update: authenticated,
  },
  admin: {
    defaultColumns: ['name', 'category', 'level'],
    useAsTitle: 'name',
  },
  fields: [
    {
      name: 'name',
      type: 'text',
      localized: true,
      required: true,
    },
    {
      name: 'category',
      type: 'select',
      options: [
        { label: 'Language', value: 'language' },
        { label: 'Frontend', value: 'frontend' },
        { label: 'Backend', value: 'backend' },
        { label: 'Database', value: 'database' },
        { label: 'DevOps', value: 'devops' },
        { label: 'Tools', value: 'tools' },
      ],
      required: true,
    },
    {
      name: 'level',
      type: 'select',
      options: [
        { label: 'Beginner', value: 'beginner' },
        { label: 'Intermediate', value: 'intermediate' },
        { label: 'Advanced', value: 'advanced' },
        { label: 'Expert', value: 'expert' },
      ],
      required: true,
    },
    {
      name: 'icon',
      type: 'text',
      admin: {
        description: 'Lucide icon name, e.g. " Braces", "Database", "Cloud"',
      },
    },
    {
      name: 'color',
      type: 'text',
      admin: {
        description: 'Optional badge color, e.g. "#3178C6"',
      },
    },
    {
      name: 'order',
      type: 'number',
      admin: {
        description: 'Lower numbers show first',
        position: 'sidebar',
      },
      defaultValue: 0,
    },
    slugField({ fieldToUse: 'name', slugify: slugifyLocalized }),
  ],
}
