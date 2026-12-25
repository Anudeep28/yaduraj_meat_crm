# Proprietary Software License Agreement

**English Meat Shop — Meat Lifecycle & Traceability Platform**

This Software License Agreement (the "**Agreement**") is made and entered into as
of **25 December 2026** (the "**Effective Date**") by and between:

**Licensor:** **Anudeep Patil**, India (email: anupatil28@gmail.com) ("**Licensor**"); and

**Licensee:** **English Meat Shop** ("**Licensee**").

Licensor and Licensee are each a "**Party**" and together the "**Parties**".

> This is a **proprietary licence**, not an open-source licence. The Software is
> licensed, not sold. No rights are granted except those expressly stated below.
> Any public availability of the source code (for example, in a GitHub
> repository) is for reference and portfolio purposes only and grants no licence
> or other rights to any third party.

## 1. Background

Licensor has developed certain proprietary software known as the
"**English Meat Shop Traceability Platform**" (the "**Software**"), a meat
life-cycle and traceability platform covering sourcing, cutting, manufacturing,
manufacturing-batch expiry, distribution to shops, stock control, and
retail/wholesale sale. Licensee wishes to obtain a licence to use the Software
for its own internal business operations. The Parties therefore agree as
follows.

## 2. Definitions

- **Software** means the application, its source and object code, database
  structure, configuration, and the associated documentation delivered by
  Licensor, excluding Third-Party Components.
- **Source Code** means the human-readable source code of the Software.
- **Third-Party Components** means open-source or third-party libraries
  embedded in or distributed with the Software, each governed by its own
  licence (MIT, BSD, Apache-2.0, etc.), listed in `THIRD_PARTY_NOTICES.md`.
- **Authorized Users** means the employees, contractors and shop staff of
  Licensee whom Licensee authorises to use the Software in connection with its
  business.
- **Deployment Environment** means the self-hosted Docker installation
  (running on Licensee's server(s), with PostgreSQL) operated for Licensee's
  own shops and facilities.
- **Licensee Data** means all business data entered, generated or stored by
  Licensee through use of the Software (for example sales, stock, customers and
  traceability records).
- **Confidential Information** has the meaning given in Section 10.

## 3. Grant of License

1. **Grant.** Subject to Licensee's compliance with this Agreement and payment
   of all fees due, Licensor grants Licensee a **non-exclusive, non-transferable,
   non-sublicensable** licence, during the Term, to install and use the Software
   **solely for Licensee's internal business operations** at its own shops and
   facilities.
2. **Scope.** The licence covers use by Licensee's Authorized Users across
   Licensee's own shops and facilities within a single Deployment Environment,
   unless a separate written order expands the scope.
3. **No ownership transfer.** This Agreement licenses, and does not sell, the
   Software. All rights not expressly granted are reserved by Licensor.
4. **No third-party use.** The Software is licensed for Licensee's own use as an
   end-user. It may not be used to provide a service bureau, hosted
   software-as-a-service, time-share, or processing service to any third party.
5. **Public availability.** If the source code is made publicly available by
   Licensor (for example, as a portfolio repository), such availability is for
   reference only and does not grant any licence, right of reuse, or other right
   to any person other than Licensee's rights under this Agreement.

## 4. Restrictions

Licensee shall not, and shall not permit any third party to:

1. copy, modify, adapt, translate, or create derivative works of the Software,
   except as expressly permitted in writing by Licensor;
2. **sell, resell, rent, lease, loan, sublicense, distribute, publish, or
   otherwise make the Software available to any third party**;
3. reverse engineer, decompile, disassemble, or otherwise attempt to derive the
   Source Code, except to the limited extent such restriction is prohibited by
   applicable law;
4. remove, obscure, or alter any proprietary notices, trademarks, or
   attribution notices (including Third-Party Component notices) in the
   Software;
5. use the Software beyond the scope in Section 3 or for the benefit of any
   entity other than Licensee; or
6. circumvent any technical measures, licence keys, or access controls.

Any breach of this Section is a material breach that may, at Licensor's option,
result in immediate termination of this Agreement.

## 5. Ownership and Intellectual Property

1. **Licensor's ownership.** As between the Parties, Licensor retains all
   right, title and interest in and to the Software, including all Intellectual
   Property Rights therein, and all modifications, enhancements, corrections
   and derivative works, whether made by Licensor, Licensee or jointly.
2. **Licensee Data.** As between the Parties, Licensee retains all right,
   title and interest in and to the Licensee Data. Licensee grants Licensor a
   limited licence to use Licensee Data solely as necessary to perform
   Licensor's obligations under this Agreement (for example, support and
   troubleshooting).
3. **Feedback.** Licensee may provide suggestions ("Feedback"). Licensor may
   use Feedback freely without obligation, and Licensee assigns all right,
   title and interest in Feedback to Licensor.

## 6. Delivery and Installation

1. **Delivery.** Licensor will deliver the Software as a self-hosted deployment
   (source code, Docker configuration and a Docker Compose configuration)
   targeting an Ubuntu server, using **PostgreSQL** as the database.
2. **Installation.** Licensor will install (or provide installation support
   for) the Software on the Deployment Environment. Unless a separate written
   statement of work ("**SOW**") states otherwise, Licensee is responsible for
   the server, operating system, backups, and network security of the
   Deployment Environment.
3. **Acceptance.** The Software is deemed accepted when it is installed and
   materially conforms to the agreed acceptance criteria, or upon Licensee's
   first productive use, whichever is earlier.
4. **Documentation.** The Software is delivered with a `README.md` describing
   setup, features, configuration, scheduled tasks and security notes.

## 7. Fees and Payment

1. **Fees.** Licensee shall pay the fees set out in the applicable written
   quotation, invoice or SOW (which may include a one-time licence fee,
   implementation fee, and/or recurring support fee).
2. **Payment terms.** Invoices are due on the terms stated on the invoice, or
   otherwise on receipt. Overdue amounts accrue interest at the lesser of
   **1.5% per month** or the maximum rate permitted by law.
3. **Taxes.** Fees are exclusive of applicable taxes, which Licensee is
   responsible for, except taxes on Licensor's income.

## 8. Support and Maintenance

1. Licensor will provide the support and maintenance services described in the
   applicable SOW or written agreement, if any. If no support is agreed, none
   is included and any support is provided on a time-and-materials basis at
   Licensor's then-current rates.
2. Support does not include issues caused by Licensee's hardware, network,
   third-party software, misuse, or unauthorised modification; custom
   development; or on-site services, unless separately agreed.

## 9. Term and Termination

1. **Term.** This Agreement begins on the Effective Date and continues in
   perpetuity (a "**perpetual licence**"), unless terminated earlier under this
   Section or a SOW specifies a subscription term.
2. **Termination for cause.** Either Party may terminate this Agreement on
   written notice if the other Party materially breaches it and fails to cure
   within **30 days** after written notice.
3. **Termination for non-payment or breach.** Licensor may suspend access or
   terminate this Agreement immediately upon non-payment, Licensee's
   insolvency, or Licensee's breach of Section 4 or Section 10.
4. **Effect of termination.** Upon termination: (a) the licence in Section 3
   ends; (b) Licensee shall cease all use of the Software, uninstall/delete all
   copies, and certify deletion in writing upon request; and (c) each Party
   shall return or destroy the other's Confidential Information. Licensor
   will, upon request and for a reasonable period, provide Licensee an export
   of Licensee Data in a standard format (for example CSV or SQL), at
   Licensee's cost.
5. **Survival.** Sections 4, 5, 9.4, 10, 11, 12, 13, 14, 16 and 17 survive
   termination.

## 10. Confidentiality

1. Each Party shall protect the other's Confidential Information using at least
   reasonable care, and use it only to perform this Agreement.
2. "**Confidential Information**" means non-public information disclosed by one
   Party to the other, including the Software, its Source Code and
   documentation, pricing and business information, but excludes information
   that is public, independently developed, rightfully received from a third
   party, or required to be disclosed by law.

## 11. Warranties and Disclaimer

1. **Limited warranty.** Licensor warrants that, for **90 days** after
   delivery, the Software will materially conform to its documented
   functionality. Licensee's sole remedy for breach of this warranty is, at
   Licensor's option, repair or replacement of the Software.
2. **Disclaimer.** EXCEPT AS EXPRESSLY STATED ABOVE, THE SOFTWARE IS PROVIDED
   "AS IS", WITHOUT WARRANTY OF ANY KIND, EXPRESS OR IMPLIED, INCLUDING
   MERCHANTABILITY, FITNESS FOR A PARTICULAR PURPOSE, NON-INFRINGEMENT, OR
   ERROR-FREE OR UNINTERRUPTED OPERATION. Licensor does not warrant that the
   Software will comply with any food-safety, regulatory or traceability
   requirement of any jurisdiction; Licensee is solely responsible for the
   regulatory compliance of its own operations and records.

## 12. Limitation of Liability

TO THE MAXIMUM EXTENT PERMITTED BY LAW, NEITHER PARTY SHALL BE LIABLE FOR ANY
INDIRECT, INCIDENTAL, SPECIAL, CONSEQUENTIAL OR PUNITIVE DAMAGES, OR FOR LOSS
OF PROFITS, REVENUE, DATA OR GOODWILL, EVEN IF ADVISED OF THE POSSIBILITY.
EACH PARTY'S TOTAL AGGREGATE LIABILITY ARISING OUT OF OR RELATED TO THIS
AGREEMENT SHALL NOT EXCEED THE TOTAL FEES PAID OR PAYABLE BY LICENSEE IN THE
**12 months** PRECEDING THE CLAIM. These limitations do not apply to a Party's
obligations under Sections 4, 5, 10 or 14, or to fraud or gross negligence.

## 13. Indemnification

1. **By Licensor.** Licensor will defend Licensee against third-party claims
   that the Software (excluding Third-Party Components and Licensee Data)
   infringes a third party's Intellectual Property Rights, and pay resulting
   damages, provided Licensee gives prompt notice, sole control of the defence,
   and reasonable assistance.
2. **By Licensee.** Licensee will indemnify Licensor against claims arising
   from Licensee's use of the Software, its Licensee Data, or its breach of
   this Agreement.

## 14. Third-Party and Open-Source Components

The Software includes Third-Party Components licensed under permissive
open-source licences (for example MIT, BSD, Apache-2.0). Those components are
provided under their own terms, which are listed in `THIRD_PARTY_NOTICES.md`
delivered with the Software. Nothing in this Agreement restricts Licensee's
rights under those licences with respect to those components. Licensor makes
no warranty with respect to Third-Party Components.

## 15. Audit

Licensor may, upon reasonable notice and no more than once per year, audit
Licensee's use of the Software to confirm compliance with the scope in
Section 3, at Licensor's expense, except that Licensee shall reimburse
reasonable audit costs if a material non-compliance is found.

## 16. Data Protection

Each Party shall comply with applicable data-protection laws with respect to
personal data processed under this Agreement. Licensee is the controller of
Licensee Data and is responsible for its lawful collection and processing.

## 17. Governing Law and Disputes

This Agreement is governed by the laws of **India**, without regard to
conflict-of-laws rules. The Parties will first attempt to resolve disputes in
good faith, and any unresolved dispute shall be subject to the exclusive
jurisdiction of the courts at **Pune, Maharashtra, India**.

## 18. General

1. **Entire agreement.** This Agreement (with any SOW) is the entire agreement
   and supersedes all prior agreements relating to the Software.
2. **Amendment.** Only by a written instrument signed by both Parties.
3. **Assignment.** Licensee may not assign this Agreement without Licensor's
   written consent; Licensor may assign it freely.
4. **Severability.** If a provision is held unenforceable, the rest remains in
   effect.
5. **No waiver.** A failure to enforce is not a waiver.
6. **Notices.** Written, to the email addresses of the Parties, or by delivery
   to their notified addresses.
7. **Independent contractors.** Nothing creates a partnership, agency, or joint
   venture.

---

**IN WITNESS WHEREOF**, the Parties have executed this Agreement as of the
Effective Date.

| **LICENSOR** | **LICENSEE** |
| --- | --- |
| Signature: ____________________ | Signature: ____________________ |
| Name: **Anudeep Patil** | Name: ____________________ |
| Title: ____________________ | Title: ____________________ |
| Date: ____________________ | Date: ____________________ |

---

*This document is a general licence template prepared for the Parties; it is not
legal advice. Have a qualified lawyer review it for your circumstances before
relying on it commercially. Third-party components remain under their own
licences — see `THIRD_PARTY_NOTICES.md`.*
