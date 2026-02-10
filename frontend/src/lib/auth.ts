import { NextAuthOptions } from "next-auth";
import GitHubProvider from "next-auth/providers/github";
import GoogleProvider from "next-auth/providers/google";

const backendBaseUrl = process.env.BACKEND_BASE_URL || "http://localhost:8080";

async function fetchOauthSettings() {
  try {
    const token = process.env.BACKEND_INTERNAL_API_TOKEN;
    const res = await fetch(`${backendBaseUrl}/api/internal/oauth-settings`, {
      headers: token ? { "X-Internal-Token": token } : {},
      cache: "no-store",
    });

    if (res.ok) {
      return await res.json();
    }
  } catch (error) {
    console.error("Error fetching OAuth settings:", error);
  }

  return null;
}

export async function getAuthOptions(): Promise<NextAuthOptions> {
  const oauthSettings = await fetchOauthSettings();

  const githubEnabled = oauthSettings?.github?.enabled ?? false;
  const googleEnabled = oauthSettings?.google?.enabled ?? false;

  const githubClientId =
    oauthSettings?.github?.clientId || process.env.GITHUB_CLIENT_ID;
  const githubClientSecret =
    oauthSettings?.github?.clientSecret || process.env.GITHUB_CLIENT_SECRET;

  const googleClientId =
    oauthSettings?.google?.clientId || process.env.GOOGLE_CLIENT_ID;
  const googleClientSecret =
    oauthSettings?.google?.clientSecret || process.env.GOOGLE_CLIENT_SECRET;

  const providers = [];

  if (githubEnabled && githubClientId && githubClientSecret) {
    providers.push(
      GitHubProvider({
        clientId: githubClientId,
        clientSecret: githubClientSecret,
      })
    );
  }

  if (googleEnabled && googleClientId && googleClientSecret) {
    providers.push(
      GoogleProvider({
        clientId: googleClientId,
        clientSecret: googleClientSecret,
      })
    );
  }

  return {
    pages: {
      signIn: "/auth/signin",
    },
    secret: process.env.SECRET,
    session: {
      strategy: "jwt",
    },
    providers,
    callbacks: {
      jwt: async (payload: any) => {
        const { token } = payload;
        const user = payload.user;

        if (user) {
          return {
            ...token,
            id: user.id,
          };
        }
        return token;
      },

      session: async ({ session, token }) => {
        if (session?.user) {
          return {
            ...session,
            user: {
              ...session.user,
              id: token?.id,
            },
          };
        }
        return session;
      },
    },
  };
}
