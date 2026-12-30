<template>
  <div class="bg-gray-50 min-h-screen">
    <nav class="bg-white border-b border-gray-100 sticky top-0 z-50">
      <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 flex justify-between items-center py-4">
        <router-link to="/" class="flex items-center gap-2 text-lg font-bold text-gray-900">
          <img src="/images/logo-icon.svg" alt="" class="h-9 w-9 rounded-lg" />
          Ratiba
        </router-link>
        <router-link
          to="/"
          class="inline-flex items-center gap-2 text-gray-600 hover:text-gray-800 font-medium text-sm"
        >
          <i class="fas fa-arrow-left text-xs"></i> Back to home
        </router-link>
      </div>
    </nav>

    <div class="legal-header">
      <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-14 sm:py-20 text-center">
        <span class="inline-block text-xs font-bold tracking-[0.2em] uppercase text-indigo-600 mb-3">Legal</span>
        <h1 class="text-3xl sm:text-5xl font-bold text-gray-900">Privacy Policy</h1>
        <span class="inline-block mt-5 bg-white border border-gray-200 text-gray-600 text-xs font-semibold px-4 py-1.5 rounded-full shadow-sm">
          Last updated: 29 December 2026
        </span>
      </div>
    </div>

    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 pb-24">
      <div class="grid grid-cols-1 lg:grid-cols-4 gap-10">
        <aside class="hidden lg:block lg:col-span-1">
          <div class="legal-toc">
            <p class="text-xs font-bold tracking-[0.1em] uppercase text-gray-400 mb-3">On this page</p>
            <a v-for="item in toc" :key="item.id" :href="`#${item.id}`">{{ item.label }}</a>
          </div>
        </aside>

        <div class="lg:col-span-3">
          <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-6 sm:p-10">
            <div class="prose-like space-y-8 text-gray-700 leading-relaxed">
              <section>
                <p>
                  Ratiba, Kampala, Uganda ("Ratiba", "we",
                  "us" or "our") operates the Ratiba platform (the
                  "Platform"). This Privacy Policy explains what personal data we
                  collect from Organizers and Attendees, how we use it, and the
                  rights available to you under the Data Protection and Privacy
                  Act, 2019 of Uganda ("the DPPA"). Ratiba acts as the
                  data controller for personal data processed through the
                  Platform.
                </p>
              </section>

              <section id="data-collected">
                <h2 class="legal-h2">1. Personal Data We Collect</h2>
                <ul class="list-disc pl-6 space-y-1">
                  <li>
                    <strong>Account data:</strong> your name, email address and
                    password (stored only in hashed form) when you sign up or sign
                    in.
                  </li>
                  <li>
                    <strong>RSVP / registration data:</strong> the name, email
                    address and phone number you submit when registering for an
                    Event.
                  </li>
                  <li>
                    <strong>Event data:</strong> for Organizers, the Event details
                    you publish (title, description, location, dates, images).
                  </li>
                  <li>
                    <strong>Transaction data:</strong> for paid Tickets, the
                    payment method, status, amount and a transaction reference.
                    Full card or mobile money credentials are handled directly by
                    our payment processor and are not stored by Ratiba.
                  </li>
                  <li>
                    <strong>Technical data:</strong> basic request information
                    (such as IP address and browser type) that is incidentally
                    logged by standard web server operation.
                  </li>
                </ul>
              </section>

              <section id="legal-basis">
                <h2 class="legal-h2">2. Legal Basis and Purpose of Processing</h2>
                <p>
                  We process personal data where necessary to perform a contract
                  with you (for example, creating your account, registering your
                  RSVP, or processing a Ticket payment), on the basis of your
                  consent (for example, where you voluntarily provide optional
                  information), or to comply with a legal obligation. Specifically,
                  we use personal data to:
                </p>
                <ul class="list-disc pl-6 space-y-1">
                  <li>create and manage your account;</li>
                  <li>
                    register you for an Event and share your RSVP details with the
                    relevant Organizer so they can manage attendance;
                  </li>
                  <li>process Ticket payments and confirm transactions;</li>
                  <li>
                    communicate with you about your account, an Event, or a
                    payment;
                  </li>
                  <li>
                    maintain the security and integrity of the Platform and
                    prevent fraud.
                  </li>
                </ul>
              </section>

              <section id="sharing">
                <h2 class="legal-h2">3. Who We Share Data With</h2>
                <p>
                  When you RSVP or purchase a Ticket for an Event, the Organizer of
                  that Event can see your name, email address and phone number so
                  they can manage their attendee list. We share payment details
                  with our third-party payment processor solely to complete your
                  transaction. We do not sell personal data to third parties. We
                  may disclose personal data where required by Ugandan law, a
                  court order, or a lawful request from a competent authority.
                </p>
              </section>

              <section id="retention">
                <h2 class="legal-h2">4. Data Retention</h2>
                <p>
                  We retain account and RSVP data for as long as your account is
                  active, and for a reasonable period afterwards to resolve
                  disputes, enforce these policies, and meet record-keeping
                  obligations that may apply to financial transactions under
                  Ugandan law. You may request earlier deletion as described in
                  Section 6 below, subject to any legal retention requirements.
                </p>
              </section>

              <section id="security">
                <h2 class="legal-h2">5. Security</h2>
                <p>
                  We apply reasonable technical and organizational measures to
                  protect personal data, including password hashing, access
                  controls restricting data to authorized roles (Attendee,
                  Organizer, Admin), and encrypted transmission of data between
                  your browser and our servers. No online service can guarantee
                  absolute security, and we encourage you to use a strong, unique
                  password.
                </p>
              </section>

              <section id="rights">
                <h2 class="legal-h2">6. Your Rights Under the DPPA, 2019</h2>
                <p>As a data subject under the DPPA, you have the right to:</p>
                <ul class="list-disc pl-6 space-y-1">
                  <li>be informed of how your personal data is used;</li>
                  <li>access the personal data we hold about you;</li>
                  <li>
                    request correction of inaccurate or incomplete personal data;
                  </li>
                  <li>
                    request deletion of personal data that we are not legally
                    required to retain;
                  </li>
                  <li>
                    object to, or request restriction of, certain processing of
                    your personal data;
                  </li>
                  <li>
                    lodge a complaint with the Personal Data Protection Office of
                    the National Information Technology Authority, Uganda
                    (NITA-U), if you believe your data has been mishandled.
                  </li>
                </ul>
                <p class="mt-2">
                  To exercise any of these rights, contact us at
                  <a
                    href="mailto:eventsmanagement@gmail.com"
                    class="text-indigo-600 hover:text-indigo-800"
                    >eventsmanagement@gmail.com</a
                  >. We will respond within a reasonable time and in accordance
                  with the DPPA.
                </p>
              </section>

              <section id="cookies">
                <h2 class="legal-h2">7. Cookies and Local Storage</h2>
                <p>
                  The Platform does not use tracking cookies. To keep you signed
                  in, it stores your authentication token and basic account
                  details in your browser's local storage; this data stays on your
                  device and is cleared when you sign out or clear your browser
                  storage.
                </p>
              </section>

              <section id="transfers">
                <h2 class="legal-h2">8. International Data Transfers</h2>
                <p>
                  Our payment processor may process transaction data outside
                  Uganda as part of providing its service. Where personal data is
                  transferred outside Uganda, we take reasonable steps to ensure it
                  continues to receive a level of protection consistent with the
                  DPPA.
                </p>
              </section>

              <section id="children">
                <h2 class="legal-h2">9. Children's Privacy</h2>
                <p>
                  The Platform is not directed at, and we do not knowingly collect
                  personal data from, individuals under 18 years of age. If you
                  believe a child has provided us with personal data, please
                  contact us so we can remove it.
                </p>
              </section>

              <section id="changes">
                <h2 class="legal-h2">10. Changes to This Policy</h2>
                <p>
                  We may update this Privacy Policy from time to time. Material
                  changes will be reflected in the "Last updated" date above, and,
                  where reasonably practicable, notified on the Platform.
                </p>
              </section>

              <section id="contact">
                <h2 class="legal-h2">11. Contact</h2>
                <p>
                  For any question about this Privacy Policy or how your personal
                  data is handled, contact
                  <a
                    href="mailto:eventsmanagement@gmail.com"
                    class="text-indigo-600 hover:text-indigo-800"
                    >eventsmanagement@gmail.com</a
                  >.
                </p>
              </section>

              <section class="legal-note">
                <p>
                  This document is provided to give Users a clear, good-faith
                  description of how data is handled under Ugandan law. It is not
                  a substitute for advice from a qualified Ugandan advocate, and
                  Ratiba recommends professional legal review before
                  relying on it for a specific commercial or regulatory situation.
                </p>
              </section>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: "PrivacyPolicy",
  data() {
    return {
      toc: [
        { id: "data-collected", label: "1. Data We Collect" },
        { id: "legal-basis", label: "2. Legal Basis & Purpose" },
        { id: "sharing", label: "3. Who We Share Data With" },
        { id: "retention", label: "4. Data Retention" },
        { id: "security", label: "5. Security" },
        { id: "rights", label: "6. Your Rights" },
        { id: "cookies", label: "7. Cookies & Local Storage" },
        { id: "transfers", label: "8. International Transfers" },
        { id: "children", label: "9. Children's Privacy" },
        { id: "changes", label: "10. Changes to This Policy" },
        { id: "contact", label: "11. Contact" },
      ],
    };
  },
};
</script>

<style scoped>
.legal-header {
  background: linear-gradient(180deg, #eef2ff 0%, #f9fafb 100%);
  border-bottom: 1px solid #f1f5f9;
}

.legal-toc {
  position: sticky;
  top: 90px;
  display: flex;
  flex-direction: column;
  gap: 0.6rem;
}

.legal-toc a {
  font-size: 0.85rem;
  font-weight: 500;
  color: #6b7280;
  transition: color 0.15s ease;
  line-height: 1.4;
}

.legal-toc a:hover {
  color: #4f46e5;
}

.legal-h2 {
  font-size: 1.25rem;
  font-weight: 700;
  color: #111827;
  margin-bottom: 0.75rem;
  padding-left: 0.9rem;
  border-left: 3px solid #4f46e5;
}

.prose-like section {
  scroll-margin-top: 90px;
}

.legal-note {
  background: #f9fafb;
  border: 1px solid #f1f5f9;
  border-radius: 1rem;
  padding: 1.25rem 1.5rem;
  font-size: 0.875rem;
  color: #6b7280;
}
</style>
