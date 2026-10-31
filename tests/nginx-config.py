"""Native parser regression; never starts Nginx or touches a running configuration."""
import argparse
import pathlib
import subprocess
import tempfile


def validate(binary, params, example, directory):
    # The include path is the one host-specific setting needed by this fixture.
    assert example.count('include fastcgi_params;') == 1
    example = example.replace('include fastcgi_params;', 'include "' + str(params) + '";')
    candidate = directory / 'nginx.conf'
    temporary_paths = ''.join(name + ' "' + str(directory / name) + '";\n' for name in
                              ['client_body_temp_path', 'proxy_temp_path', 'fastcgi_temp_path',
                               'uwsgi_temp_path', 'scgi_temp_path'])
    candidate.write_text('error_log stderr;\npid "' + str(directory / 'nginx.pid') + '";\n'
                         'events {}\nhttp { access_log off;\n' + temporary_paths +
                         'server { listen 127.0.0.1:18994;\n' + example + '\n} }\n',
                         encoding='utf-8', newline='\n')
    return subprocess.run([str(binary), '-t', '-c', str(candidate), '-p', str(directory) + '/'],
                          capture_output=True, text=True, timeout=30)


def main():
    parser = argparse.ArgumentParser(description=__doc__)
    parser.add_argument('--nginx', type=pathlib.Path, default=pathlib.Path('/usr/sbin/nginx'))
    parser.add_argument('--fastcgi-params', type=pathlib.Path, default=pathlib.Path('/etc/nginx/fastcgi_params'))
    args = parser.parse_args()
    assert args.nginx.is_file() and args.fastcgi_params.is_file(), 'Native Nginx and fastcgi_params are required'
    example = (pathlib.Path(__file__).resolve().parents[1] / 'deploy/nginx.conf.example').read_text(encoding='utf-8')
    quoted = 'location ~ "^/storage-check-[a-f0-9]{24}\\.txt$"'
    assert example.count(quoted) == 1, 'The quantifier-containing regex must be quoted'
    with tempfile.TemporaryDirectory(prefix='tendercrm-nginx-') as temporary:
        directory = pathlib.Path(temporary)
        positive = validate(args.nginx, args.fastcgi_params, example, directory)
        assert positive.returncode == 0, 'Shipped Nginx example is invalid: ' + positive.stderr
        negative = validate(args.nginx, args.fastcgi_params,
                            example.replace(quoted, quoted.replace('"', '')), directory)
        assert negative.returncode != 0, 'Native parser accepted the formerly broken unquoted quantifier'
    print('Native Nginx example: valid configuration PASS; unquoted-quantifier regression rejected PASS. No server started.')


if __name__ == '__main__':
    main()
