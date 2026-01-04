export const pricingFaqs = [
  {
    question: 'What counts as an "active customer"?',
    answer:
      "An active customer is any customer who has placed at least one order or has an active subscription in the billing month. Inactive customers don't count toward your total, so you only pay for customers you're actually serving.",
  },
  {
    question: 'Do I need a credit card for the free trial?',
    answer:
      "No. You can start your 30-day free trial without entering any payment information. You'll have full access to all features during the trial. We'll only ask for payment details when you're ready to continue after the trial ends.",
  },
  {
    question: 'Can I change plans later?',
    answer:
      "Our pricing automatically adjusts based on your usage. As your customer count grows or shrinks, your pricing tier adjusts at the start of the next billing cycle. There's nothing you need to do - it happens automatically.",
  },
  {
    question: 'What happens if I exceed my tier mid-month?',
    answer:
      "We don't interrupt your service or charge you extra mid-month. If you exceed your tier's customer limit, you'll simply be billed at the next tier rate starting the following month. We'll notify you before any pricing changes.",
  },
  {
    question: 'Is there a long-term contract?',
    answer:
      "No. CycleBite is month-to-month with no long-term commitment required. You can cancel anytime and you'll continue to have access until the end of your current billing period.",
  },
  {
    question: 'Do you offer discounts for annual billing?',
    answer:
      'Yes! Pay annually and receive 2 months free (save ~17%). Contact us at support@cyclebite.com to set up annual billing.',
  },
  {
    question: 'What payment methods do you accept?',
    answer:
      'We accept all major credit cards (Visa, Mastercard, American Express) and can set up ACH bank transfers for annual plans. All payments are processed securely through Stripe.',
  },
  {
    question: "Can I get a refund if CycleBite isn't right for me?",
    answer:
      "If you're not satisfied within the first 30 days after your trial ends, contact us and we'll issue a full refund. We want you to be confident that CycleBite is the right fit for your operation.",
  },
]

export const pricingTiers = [
  { customers: '1-25', price: 49 },
  { customers: '26-50', price: 99 },
  { customers: '51-100', price: 179 },
  { customers: '101-250', price: 299 },
  { customers: '251+', price: null },
]

export const includedFeatures = [
  'Unlimited menus',
  'Unlimited recipes',
  'Customer CRM',
  'Ordering portal',
  'Kitchen display',
  'Reports & analytics',
  'Email support',
  'API access',
]
