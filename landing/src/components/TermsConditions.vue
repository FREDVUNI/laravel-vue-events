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
        <h1 class="text-3xl sm:text-5xl font-bold text-gray-900">Terms and Conditions</h1>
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
                  These Terms and Conditions ("Terms") govern access to and use of
                  the Ratiba platform, including its website, APIs and
                  any associated mobile or desktop applications (together, the
                  "Platform"), operated by Ratiba, Kampala, Uganda
                  ("Ratiba", "we", "us" or "our"). By creating an
                  account, browsing events, registering for an event, or purchasing
                  a ticket through the Platform, you ("User", "you") agree to be
                  bound by these Terms. If you do not agree, you must not use the
                  Platform.
                </p>
              </section>

              <section id="definitions">
                <h2 class="legal-h2">1. Definitions</h2>
                <ul class="list-disc pl-6 space-y-1">
                  <li>
                    <strong>Organizer</strong> means a User who creates, publishes
                    or manages an Event on the Platform.
                  </li>
                  <li>
                    <strong>Attendee</strong> means a User who registers for,
                    RSVPs to, or purchases a Ticket to an Event.
                  </li>
                  <li>
                    <strong>Event</strong> means any gathering, conference, show or
                    activity listed on the Platform by an Organizer.
                  </li>
                  <li>
                    <strong>Ticket</strong> means proof of registration or
                    purchased entry to an Event, whether paid or free.
                  </li>
                </ul>
              </section>

              <section id="eligibility">
                <h2 class="legal-h2">2. Eligibility and Accounts</h2>
                <p>
                  You must be at least 18 years old, or have the legal capacity to
                  enter into binding contracts under the Contracts Act, 2010 of
                  Uganda, to create an account or purchase a Ticket. You are
                  responsible for providing accurate registration information
                  (including your name, email address and phone number), for
                  keeping your password confidential, and for all activity that
                  occurs under your account. Notify us immediately at
                  eventsmanagement@gmail.com if you suspect unauthorized use of
                  your account.
                </p>
              </section>

              <section id="organizers">
                <h2 class="legal-h2">3. Organizer Responsibilities</h2>
                <p>
                  Organizers are solely responsible for the accuracy of the Event
                  information they publish (including date, time, venue and
                  description), for obtaining any licences, permits or approvals
                  required by Ugandan law or local authorities to host the Event,
                  and for honouring the terms under which Tickets were sold or
                  RSVPs accepted. Ratiba is not a party to, and assumes
                  no liability for, the relationship between an Organizer and an
                  Attendee, except as expressly stated in these Terms.
                </p>
              </section>

              <section id="rsvps">
                <h2 class="legal-h2">4. RSVPs, Tickets and Payments</h2>
                <p>
                  Where an Event is free, registering an RSVP reserves your place
                  subject to availability and the Organizer's own conditions. Where
                  an Event requires payment, Ticket prices are set by the Organizer
                  and displayed before checkout; payments are processed through a
                  third-party payment processor, and Ratiba does not
                  store your full card or mobile money credentials. All amounts
                  are inclusive of any fees disclosed at checkout unless stated
                  otherwise. Refunds, exchanges and cancellations are governed by
                  the Organizer's stated policy for that Event; where no policy is
                  stated, Tickets are non-refundable except where an Event is
                  cancelled by its Organizer or by Ratiba, in which case
                  a refund of the Ticket price (excluding non-recoverable
                  processing fees) will be arranged within a reasonable time.
                </p>
              </section>

              <section id="conduct">
                <h2 class="legal-h2">5. Prohibited Conduct</h2>
                <p>You agree not to:</p>
                <ul class="list-disc pl-6 space-y-1">
                  <li>
                    provide false, misleading or impersonated registration details;
                  </li>
                  <li>
                    use the Platform to commit fraud, resell Tickets in breach of
                    an Organizer's policy, or circumvent payment obligations;
                  </li>
                  <li>
                    interfere with, probe, or attempt to gain unauthorized access
                    to the Platform or other Users' accounts or data, which may
                    also constitute an offence under the Computer Misuse Act, 2011
                    of Uganda;
                  </li>
                  <li>
                    upload unlawful, defamatory, or infringing content as part of
                    an Event listing.
                  </li>
                </ul>
              </section>

              <section id="ip">
                <h2 class="legal-h2">6. Intellectual Property</h2>
                <p>
                  The Platform's software, design, logos and branding are the
                  property of Ratiba or its licensors and may not be
                  copied, reproduced or distributed without prior written consent.
                  Organizers retain ownership of the Event content they upload, but
                  grant Ratiba a licence to display and distribute that
                  content solely for operating the Platform.
                </p>
              </section>

              <section id="liability">
                <h2 class="legal-h2">7. Disclaimers and Limitation of Liability</h2>
                <p>
                  The Platform is provided "as is" and "as available." To the
                  fullest extent permitted by the laws of Uganda, Ratiba
                  disclaims all warranties, express or implied, regarding the
                  Platform's availability, accuracy or fitness for a particular
                  purpose, and does not guarantee that any Event will take place as
                  advertised. Ratiba's aggregate liability for any
                  claim arising from use of the Platform is limited to the amount
                  of fees, if any, paid by you to Ratiba (as opposed to
                  an Organizer) in the twelve months preceding the claim, except
                  where such limitation is not permitted by law.
                </p>
              </section>

              <section id="suspension">
                <h2 class="legal-h2">8. Suspension and Termination</h2>
                <p>
                  We may suspend or terminate your account, or remove an Event
                  listing, if we reasonably believe these Terms have been
                  violated, or to comply with a legal obligation. You may close
                  your account at any time by contacting
                  eventsmanagement@gmail.com.
                </p>
              </section>

              <section id="law">
                <h2 class="legal-h2">9. Governing Law and Disputes</h2>
                <p>
                  These Terms are governed by the laws of the Republic of Uganda,
                  including the Contracts Act, 2010 and the Electronic
                  Transactions Act, 2011. Any dispute arising out of or relating to
                  these Terms or your use of the Platform shall be subject to the
                  exclusive jurisdiction of the courts sitting in Kampala, Uganda,
                  without prejudice to any mandatory consumer protections
                  available to you under Ugandan law.
                </p>
              </section>

              <section id="changes">
                <h2 class="legal-h2">10. Changes to These Terms</h2>
                <p>
                  We may update these Terms from time to time. Material changes
                  will be notified by updating the "Last updated" date above, and,
                  where reasonably practicable, by notice on the Platform. Continued
                  use of the Platform after changes take effect constitutes
                  acceptance of the revised Terms.
                </p>
              </section>

              <section id="contact">
                <h2 class="legal-h2">11. Contact</h2>
                <p>
                  Questions about these Terms can be sent to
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
                  description of the terms governing use of the Platform under
                  Ugandan law. It is not a substitute for advice from a qualified
                  Ugandan advocate, and Ratiba recommends professional
                  legal review before relying on it for a specific commercial or
                  regulatory situation.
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
  name: "TermsConditions",
  data() {
    return {
      toc: [
        { id: "definitions", label: "1. Definitions" },
        { id: "eligibility", label: "2. Eligibility and Accounts" },
        { id: "organizers", label: "3. Organizer Responsibilities" },
        { id: "rsvps", label: "4. RSVPs, Tickets and Payments" },
        { id: "conduct", label: "5. Prohibited Conduct" },
        { id: "ip", label: "6. Intellectual Property" },
        { id: "liability", label: "7. Disclaimers and Liability" },
        { id: "suspension", label: "8. Suspension and Termination" },
        { id: "law", label: "9. Governing Law and Disputes" },
        { id: "changes", label: "10. Changes to These Terms" },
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
