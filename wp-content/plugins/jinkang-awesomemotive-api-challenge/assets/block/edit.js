import { useEffect, useState } from '@wordpress/element';
import { InspectorControls, useBlockProps } from '@wordpress/block-editor';
import { PanelBody, ToggleControl, Spinner, Notice } from '@wordpress/components';

const fetchData = async () => {
  const { ajaxUrl, action, nonce } = window.JK_API_CHALLENGE || {};
  const res = await window.fetch(`${ajaxUrl}?action=${action}&_ajax_nonce=${nonce}`);
  const json = await res.json();
  if (json?.success) return json.data;
  throw new Error(json?.data?.message || 'Failed to fetch data');
};

export default function Edit({ attributes, setAttributes }) {
  const { showId, showFname, showLname, showEmail, showDate } = attributes;
  const [data, setData] = useState(null);
  const [error, setError] = useState('');
  const [loading, setLoading] = useState(true);

  useEffect(() => {
    fetchData()
      .then((d) => { setData(d); setError(''); })
      .catch((e) => { setError(e.message); })
      .finally(() => setLoading(false));
  }, []);

  const blockProps = useBlockProps({ className: 'jk-api-table' });

  return (
    <div {...blockProps}>
      <InspectorControls>
        <PanelBody title="Columns" initialOpen>
          <ToggleControl label="Show ID" checked={!!showId} onChange={(v) => setAttributes({ showId: !!v })} />
          <ToggleControl label="Show First Name" checked={!!showFname} onChange={(v) => setAttributes({ showFname: !!v })} />
          <ToggleControl label="Show Last Name" checked={!!showLname} onChange={(v) => setAttributes({ showLname: !!v })} />
          <ToggleControl label="Show Email" checked={!!showEmail} onChange={(v) => setAttributes({ showEmail: !!v })} />
          <ToggleControl label="Show Date" checked={!!showDate} onChange={(v) => setAttributes({ showDate: !!v })} />
        </PanelBody>
      </InspectorControls>

      {loading && <Spinner />}
      {error && <Notice status="error" isDismissible={false}>{error}</Notice>}

      {data && (
        <div>
          <h3>{data.title}</h3>
          <table>
            <thead>
              <tr>
                {showId && <th>ID</th>}
                {showFname && <th>First Name</th>}
                {showLname && <th>Last Name</th>}
                {showEmail && <th>Email</th>}
                {showDate && <th>Date</th>}
              </tr>
            </thead>
            <tbody>
              {data.rows.map((row, i) => (
                <tr key={i}>
                  {showId && <td>{row.id}</td>}
                  {showFname && <td>{row.fname}</td>}
                  {showLname && <td>{row.lname}</td>}
                  {showEmail && <td>{row.email}</td>}
                  {showDate && <td>{row.date}</td>}
                </tr>
              ))}
            </tbody>
          </table>
        </div>
      )}
    </div>
  );
}
