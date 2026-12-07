# n8n: contact form leads

When someone sends the contact form, WordPress also posts the message to n8n. n8n then saves the lead in a Google Sheet and emails the sender an automatic reply. Contact Form 7 still emails you as before; n8n only makes an extra copy.

```
Contact form (CF7) ──► dawood-data/src/Leads.php ──► n8n webhook
                                                     ├─ Lead fields (Date, Name, Email, Subject, Message, Page, Status)
                                                     ├─ Save to Google Sheets (sheet "Leads")
                                                     └─ Auto-reply (Gmail) to the sender
```

## Files

- `contact-leads.workflow.json`: the workflow. Import it in n8n with **Workflows → Import from file**, or run `n8n import:workflow --input=docs/n8n/contact-leads.workflow.json`.
- `source/web/wp-content/mu-plugins/dawood-data/src/Leads.php`: the WordPress side. It does nothing unless `wp-config.php` defines the webhook URL:

  ```php
  define( 'DAWOOD_LEADS_WEBHOOK', 'http://localhost:5678/webhook/dawood-contact-0e4ca83ccc75cdba' );
  ```

  The live site has no such line, so it doesn't send anything to n8n. It would need an n8n instance that the live server can reach.

## Setup in n8n

You only do this once. Never paste keys or passwords anywhere except n8n's own credential forms.

1. **Google Sheet.** Create a sheet named **Leads**. Put these headers in row 1: `Date | Name | Email | Subject | Message | Page | Status`.
2. **Save to Google Sheets** node:
   - Create a Google Sheets credential (OAuth2, with your own Google Cloud client).
   - Paste the sheet's URL into **Document**.
3. **Auto-reply (Gmail)** node: create a Gmail credential (OAuth2).
4. **Turn the workflow on** with the **Active** toggle. The production URL `/webhook/…` only answers while the workflow is active.
5. **Test it.** Send the form on http://dawood.test/contact/. A new row appears in the sheet, and the sender gets the reply.

If n8n isn't running, the form still works. WordPress writes `[dawood leads] webhook failed` to the PHP error log and moves on.

## Ideas for later

- Add an **IF** node on `Subject = "A slow or hacked website"` that sends you a priority alert.
- Use the `Status` column (New → Replied → Won/Lost) as a simple lead pipeline.
